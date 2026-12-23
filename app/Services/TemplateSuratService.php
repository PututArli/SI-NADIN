<?php

namespace App\Services;

use App\Models\TemplateSurat;
use App\Services\Security\HtmlSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class TemplateSuratService
{
    public function __construct(
        private readonly HtmlSanitizerService $sanitizer
    ) {
    }
    public function paginateForAdmin(?string $search = null, ?string $kategori = null, int $perPage = 15): LengthAwarePaginator
    {
        return TemplateSurat::query()
            ->withCount('riwayatSurat')
            ->when($search, function ($query, $term) {
                $like = '%' . trim($term) . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('nama_template', 'like', $like)
                        ->orWhere('kode_surat', 'like', $like)
                        ->orWhere('deskripsi', 'like', $like);
                });
            })
            ->when($kategori, fn ($query, $kat) => $query->where('kategori', $kat))
            ->orderBy('urutan')
            ->orderBy('nama_template')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function catalogForUser(?string $search = null, ?string $kategori = null): Collection
    {
        return TemplateSurat::query()
            ->where('status_aktif', true)
            ->when($search, function ($query, $term) {
                $like = '%' . trim($term) . '%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('nama_template', 'like', $like)
                        ->orWhere('kode_surat', 'like', $like)
                        ->orWhere('deskripsi', 'like', $like);
                });
            })
            ->when($kategori, fn ($query, $kat) => $query->where('kategori', $kat))
            ->orderBy('urutan')
            ->orderBy('nama_template')
            ->get();
    }

    public function categories(bool $onlyActive = false): Collection
    {
        return TemplateSurat::query()
            ->when($onlyActive, fn ($query) => $query->where('status_aktif', true))
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');
    }

    public function create(array $data): TemplateSurat
    {
        $data['kode_surat'] = Str::upper(trim($data['kode_surat']));
        $data['isi_template_html'] = $this->sanitizer->sanitize((string) ($data['isi_template_html'] ?? ''));
        $data['skema_form_json'] = $this->normalizeFormSchema($data['skema_form_json'] ?? []);

        return TemplateSurat::query()->create($data);
    }

    public function update(TemplateSurat $template, array $data): TemplateSurat
    {
        $data['kode_surat'] = Str::upper(trim($data['kode_surat']));
        $data['isi_template_html'] = $this->sanitizer->sanitize((string) ($data['isi_template_html'] ?? ''));
        $data['skema_form_json'] = $this->normalizeFormSchema($data['skema_form_json'] ?? []);
        $template->update($data);

        return $template->fresh();
    }

    public function toggleStatus(TemplateSurat $template): TemplateSurat
    {
        $template->update([
            'status_aktif' => ! $template->status_aktif,
        ]);

        return $template->fresh();
    }

    public function delete(TemplateSurat $template): bool
    {
        if ($template->riwayatSurat()->withTrashed()->exists()) {
            return false;
        }

        $template->delete();

        return true;
    }

    public function normalizeFormSchema(array $fields): array
    {
        $allowedTypes = ['text', 'textarea', 'date', 'select', 'number', 'pegawai_multi'];
        $allowedAutofill = ['', 'nama', 'nip', 'pangkat_golongan', 'jabatan', 'unit_kerja', 'email', 'telepon'];
        $normalized = [];
        $usedKeys = [];

        foreach ($fields as $field) {
            if (! is_array($field)) {
                continue;
            }

            $label = trim((string) ($field['label'] ?? ''));
            $key = $this->kodeVariabel($field);

            if ($key === '' || in_array($key, $usedKeys, true)) {
                continue;
            }

            $usedKeys[] = $key;
            $type = in_array($field['type'] ?? '', $allowedTypes, true) ? $field['type'] : 'text';
            $autofill = in_array($field['autofill'] ?? '', $allowedAutofill, true) ? ($field['autofill'] ?? '') : '';

            $entry = [
                'key' => $key,
                'label' => $label !== '' ? $label : Str::headline($key),
                'type' => $type,
                'required' => (bool) ($field['required'] ?? false),
            ];

            if ($autofill !== '' && $type !== 'pegawai_multi') {
                $entry['autofill'] = $autofill;
            }

            $placeholder = trim((string) ($field['placeholder'] ?? ''));
            if ($placeholder !== '') {
                $entry['placeholder'] = $placeholder;
            }

            if ($type === 'select') {
                $rawOptions = $field['options'] ?? [];
                if (is_string($rawOptions)) {
                    $rawOptions = preg_split('/\r\n|\r|\n|,/', $rawOptions) ?: [];
                }
                $options = array_values(array_filter(array_map(fn ($v) => trim((string) $v), (array) $rawOptions)));
                $entry['options'] = $options;
            }

            $normalized[] = $entry;
        }

        return $normalized;
    }

    /**
     * Kesalahan yang tanpa pemeriksaan ini baru terlihat di surat jadi: kolom ganda, pilihan kosong,
     * dan variabel tanpa kolom isian.
     *
     * @return list<string>
     */
    public function periksaKolom(array $fields, string $html): array
    {
        $masalah = [];
        $kunci = array_column($this->systemPlaceholders(), 'key');

        foreach (array_values(array_filter($fields, 'is_array')) as $urutan => $field) {
            $key = $this->kodeVariabel($field);
            if ($key === '') {
                $masalah[] = 'Kolom ke-' . ($urutan + 1) . ' belum bernama. Isi Nama Kolom atau hapus kolomnya.';
                continue;
            }

            $label = trim((string) ($field['label'] ?? '')) ?: $key;
            if (in_array($key, $kunci, true)) {
                $masalah[] = "Kode {$key} pada kolom \"{$label}\" sudah dipakai. Tekan Atur pada kolom itu, lalu ganti Kode Kolom.";
            }
            if (($field['type'] ?? '') === 'select' && array_filter((array) ($field['options'] ?? []), fn ($v): bool => trim((string) $v) !== '') === []) {
                $masalah[] = "Kolom \"{$label}\" berjenis Pilihan, tetapi daftar pilihannya masih kosong.";
            }
            $kunci[] = $key;
        }

        preg_match_all('/\{\{([^{}]+)\}\}/', $html, $cocok);
        foreach (array_diff(array_unique($cocok[1]), $kunci) as $variabel) {
            $variabel = strip_tags($variabel);
            $masalah[] = "Kode {{{$variabel}}} di isi surat tidak dikenali. Tambahkan kolomnya atau perbaiki penulisannya.";
        }

        return $masalah;
    }

    private function kodeVariabel(array $field): string
    {
        $asal = trim((string) ($field['key'] ?? '')) ?: trim((string) ($field['label'] ?? ''));

        return trim(Str::snake((string) preg_replace('/[^a-zA-Z0-9_]+/', '_', $asal)), '_');
    }

    public function systemPlaceholders(): array
    {
        return [
            ['key' => 'nomor_surat', 'label' => 'Nomor Surat'],
            ['key' => 'tanggal_surat', 'label' => 'Tanggal Surat'],
            ['key' => 'nama_instansi', 'label' => 'Nama Instansi'],
            ['key' => 'sub_instansi', 'label' => 'Sub Instansi'],
            ['key' => 'alamat_instansi', 'label' => 'Alamat Instansi'],
            ['key' => 'kontak_instansi', 'label' => 'Kontak Instansi'],
            ['key' => 'kota_instansi', 'label' => 'Kota Instansi'],
            ['key' => 'nama_penandatangan', 'label' => 'Nama Penandatangan'],
            ['key' => 'nip_penandatangan', 'label' => 'NIP Penandatangan'],
            ['key' => 'jabatan_penandatangan', 'label' => 'Jabatan Penandatangan'],
        ];
    }
}
