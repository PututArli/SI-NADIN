<?php

namespace App\Services;

use App\Models\Pegawai;
use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Models\User;
use App\Services\Security\HtmlSanitizerService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuratGeneratorService
{
    public function __construct(
        private readonly NomorSuratService $nomorSuratService,
        private readonly PengaturanInstansiService $instansiService,
        private readonly HtmlSanitizerService $sanitizer
    ) {
    }

    public function formatTanggalIndonesia(?string $value): string
    {
        if (! $value) {
            return '';
        }

        try {
            $date = Carbon::parse($value);
        } catch (\Throwable) {
            return e($value);
        }

        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return $date->day . ' ' . ($bulan[(int) $date->month] ?? '') . ' ' . $date->year;
    }

    public function resolvePaperSize(TemplateSurat $template, PengaturanInstansi $instansi, ?string $requestedSize = null): string
    {
        $candidate = strtoupper((string) ($requestedSize ?: $template->ukuran_kertas_override ?: $instansi->ukuran_kertas));

        return in_array($candidate, ['A4', 'F4'], true) ? $candidate : 'A4';
    }

    public function renderBodyHtml(
        TemplateSurat $template,
        PengaturanInstansi $instansi,
        array $inputData,
        string $nomorSurat,
        Carbon $tanggalSurat
    ): string {
        $replacements = [
            '{{nomor_surat}}' => e($nomorSurat),
            '{{tanggal_surat}}' => e($this->formatTanggalIndonesia($tanggalSurat->toDateString())),
            '{{nama_instansi}}' => e((string) $instansi->nama_instansi),
            '{{sub_instansi}}' => e((string) ($instansi->sub_instansi ?? '')),
            '{{alamat_instansi}}' => e((string) $instansi->alamat),
            '{{kontak_instansi}}' => e((string) ($instansi->kontak ?? '')),
            '{{kota_instansi}}' => e((string) ($instansi->kota_instansi ?? 'Bandar Lampung')),
            '{{nama_penandatangan}}' => e((string) $instansi->nama_penandatangan),
            '{{nip_penandatangan}}' => e((string) ($instansi->nip_penandatangan ?? '-')),
            '{{jabatan_penandatangan}}' => e((string) $instansi->jabatan_penandatangan),
        ];

        foreach (($template->skema_form_json ?? []) as $field) {
            $key = $field['key'] ?? '';
            if ($key === '') {
                continue;
            }

            $type = $field['type'] ?? 'text';
            $rawValue = $inputData[$key] ?? '';

            if ($type === 'pegawai_multi') {
                $replacements['{{' . $key . '}}'] = $this->renderDaftarPegawai(is_array($rawValue) ? $rawValue : [], $template->jenis_naskah);
                continue;
            }

            if ($type === 'date') {
                $replacements['{{' . $key . '}}'] = e($this->formatTanggalIndonesia((string) $rawValue));
                continue;
            }

            if ($type === 'textarea') {
                $replacements['{{' . $key . '}}'] = nl2br(e((string) $rawValue));
                continue;
            }

            $replacements['{{' . $key . '}}'] = e((string) $rawValue);
        }

        $safeTemplateHtml = $this->sanitizer->sanitize((string) $template->isi_template_html);

        return strtr($safeTemplateHtml, $replacements);
    }

    /** Contoh 6c dan 6f memakai daftar identitas; tabel dipakai jika pegawainya lebih dari tiga. */
    private function renderDaftarPegawai(array $pegawaiList, ?string $jenisNaskah): string
    {
        if ($jenisNaskah !== 'penugasan' || $pegawaiList === [] || count($pegawaiList) > 3) {
            return $this->renderDaftarPegawaiTable($pegawaiList);
        }

        $rows = '';
        foreach (array_values($pegawaiList) as $index => $item) {
            $identitas = ['Nama' => 'nama', 'NIP' => 'nip', 'Pangkat/Gol' => 'pangkat_golongan', 'Jabatan' => 'jabatan'];
            foreach ($identitas as $label => $kunci) {
                $rows .= '<tr>'
                    . '<td style="width: 6%;">' . ($kunci === 'nama' ? ($index + 1) . '.' : '') . '</td>'
                    . '<td style="width: 25%;">' . $label . '</td>'
                    . '<td style="width: 4%;">:</td>'
                    . '<td>' . e((string) ($item[$kunci] ?? '')) . '</td>'
                    . '</tr>';
            }
        }

        return '<table class="surat-bagian-table">' . $rows . '</table>';
    }

    public function renderDaftarPegawaiTable(array $pegawaiList): string
    {
        if (count($pegawaiList) === 0) {
            return '<p><em>Belum ada pegawai yang dipilih.</em></p>';
        }

        $rows = '';
        foreach (array_values($pegawaiList) as $index => $item) {
            $no = $index + 1;
            $nama = e((string) ($item['nama'] ?? ''));
            $nip = e((string) ($item['nip'] ?? ''));
            $pangkat = e((string) ($item['pangkat_golongan'] ?? ''));
            $jabatan = e((string) ($item['jabatan'] ?? ''));
            $unit = e((string) ($item['unit_kerja'] ?? ''));

            $rows .= '<tr>'
                . '<td style="text-align: center; vertical-align: top;">' . $no . '</td>'
                . '<td style="vertical-align: top;"><strong>' . $nama . '</strong><br>NIP ' . $nip . '</td>'
                . '<td style="vertical-align: top;">' . $pangkat . '</td>'
                . '<td style="vertical-align: top;">' . $jabatan . ($unit !== '' ? '<br>' . $unit : '') . '</td>'
                . '</tr>';
        }

        return '<table class="surat-pegawai-table">'
            . '<thead><tr>'
            . '<th style="width: 7%;">No</th>'
            . '<th style="width: 34%;">Nama / NIP</th>'
            . '<th style="width: 24%;">Pangkat / Golongan</th>'
            . '<th style="width: 35%;">Jabatan / Unit Kerja</th>'
            . '</tr></thead>'
            . '<tbody>' . $rows . '</tbody>'
            . '</table>';
    }

    public function composeFullDocumentHtml(
        TemplateSurat $template,
        PengaturanInstansi $instansi,
        string $bodyHtml,
        Carbon $tanggalSurat,
        bool $embedAssetsAsDataUri = false,
        ?RiwayatSurat $riwayat = null
    ): string {
        $logoSrc = $this->resolveAbsoluteImageSrc($instansi->logoAbsolutePath(), $instansi->logoUrl(), $embedAssetsAsDataUri);
        $ttdSrc = $this->resolvePublicAssetSrc($instansi->gambar_ttd, $instansi->ttdUrl(), $embedAssetsAsDataUri);

        return view('surat.partials.document-sheet', [
            'template' => $template,
            'instansi' => $instansi,
            'bodyHtml' => $this->sanitizer->sanitize($bodyHtml),
            'tanggalFormatted' => $this->formatTanggalIndonesia($tanggalSurat->toDateString()),
            'logoSrc' => $logoSrc,
            'ttdSrc' => $ttdSrc,
            'riwayat' => $riwayat,
        ])->render();
    }

    public function createAndArchive(
        User $user,
        TemplateSurat $template,
        array $inputData,
        Carbon $tanggalSurat,
        ?string $manualNomorSurat = null,
        ?int $pegawaiId = null,
        ?string $requestedPaperSize = null
    ): RiwayatSurat {
        $instansi = $this->instansiService->get();
        $normalizedInput = $this->normalizeSubmittedInput($template, $inputData);
        $ukuranKertas = $this->resolvePaperSize($template, $instansi, $requestedPaperSize);
        $needsApproval = $instansi->wajib_persetujuan_admin && ! $user->isAdmin();

        return DB::transaction(function () use (
            $user,
            $template,
            $instansi,
            $normalizedInput,
            $tanggalSurat,
            $manualNomorSurat,
            $pegawaiId,
            $ukuranKertas,
            $needsApproval
        ) {
            if ($needsApproval) {
                $nomorUrut = 0;
                $nomorSurat = 'PENGAJUAN-' . strtoupper($template->kode_surat) . '-' . Str::upper(Str::random(4));
                $nomorDalamSurat = '[Menunggu Nomor Resmi TU]';
                $statusSurat = RiwayatSurat::STATUS_MENUNGGU;
                $disetujuiOleh = null;
                $disetujuiPada = null;
            } else {
                $previewNomor = $this->nomorSuratService->generatePreview($template, $instansi, $tanggalSurat);
                $nomorSurat = $previewNomor['nomor_surat'];
                $nomorUrut = $previewNomor['nomor_urut'];

                if ($user->isAdmin() && $manualNomorSurat !== null && trim($manualNomorSurat) !== '') {
                    $nomorSurat = trim($manualNomorSurat);
                }

                $nomorDalamSurat = $nomorSurat;
                $statusSurat = RiwayatSurat::STATUS_DISETUJUI;
                $disetujuiOleh = $user->id;
                $disetujuiPada = now();
            }

            $bodyHtml = $this->renderBodyHtml($template, $instansi, $normalizedInput, $nomorDalamSurat, $tanggalSurat);
            $judulRingkas = $this->buildJudulRingkas($template, $normalizedInput);

            return RiwayatSurat::query()->create([
                'nomor_surat' => $nomorSurat,
                'nomor_urut' => $nomorUrut,
                'kode_surat' => strtoupper($template->kode_surat),
                'bulan_surat' => (int) $tanggalSurat->month,
                'tahun_surat' => (int) $tanggalSurat->year,
                'template_id' => $template->id,
                'user_id' => $user->id,
                'pegawai_id' => $pegawaiId,
                'judul_ringkas' => $judulRingkas,
                'data_input_json' => $normalizedInput,
                'hasil_html' => $bodyHtml,
                'tanggal_surat' => $tanggalSurat->toDateString(),
                'ukuran_kertas' => $ukuranKertas,
                'status_surat' => $statusSurat,
                'disetujui_oleh' => $disetujuiOleh,
                'disetujui_pada' => $disetujuiPada,
                'kode_verifikasi' => Str::upper(Str::random(12)),
            ]);
        });
    }

    public function extractDuplicatePayload(RiwayatSurat $riwayat): array
    {
        return [
            'pegawai_id' => $riwayat->pegawai_id,
            'ukuran_kertas' => $riwayat->ukuran_kertas,
            'data_input' => is_array($riwayat->data_input_json) ? $riwayat->data_input_json : [],
        ];
    }

    private function normalizeSubmittedInput(TemplateSurat $template, array $inputData): array
    {
        $normalized = [];

        foreach (($template->skema_form_json ?? []) as $field) {
            $key = $field['key'] ?? '';
            if ($key === '') {
                continue;
            }

            $type = $field['type'] ?? 'text';
            $value = $inputData[$key] ?? null;

            if ($type === 'pegawai_multi') {
                $ids = [];
                $rows = [];
                if (is_array($value)) {
                    foreach ($value as $entry) {
                        if (is_numeric($entry)) {
                            $ids[] = (int) $entry;
                        } elseif (is_array($entry) && ! empty($entry['id'])) {
                            $ids[] = (int) $entry['id'];
                        } elseif (is_array($entry) && ! empty($entry['nama'])) {
                            $rows[] = [
                                'id' => $entry['id'] ?? null,
                                'nip' => (string) ($entry['nip'] ?? ''),
                                'nama' => (string) ($entry['nama'] ?? ''),
                                'pangkat_golongan' => (string) ($entry['pangkat_golongan'] ?? ''),
                                'jabatan' => (string) ($entry['jabatan'] ?? ''),
                                'unit_kerja' => (string) ($entry['unit_kerja'] ?? ''),
                            ];
                        }
                    }
                }

                if (count($ids) > 0) {
                    $pegawaiMap = Pegawai::query()->whereIn('id', $ids)->get()->keyBy('id');
                    foreach ($ids as $id) {
                        if (isset($pegawaiMap[$id])) {
                            $p = $pegawaiMap[$id];
                            $rows[] = [
                                'id' => $p->id,
                                'nip' => $p->nip,
                                'nama' => $p->nama,
                                'pangkat_golongan' => $p->pangkat_golongan,
                                'jabatan' => $p->jabatan,
                                'unit_kerja' => $p->unit_kerja,
                            ];
                        }
                    }
                }

                $normalized[$key] = $rows;
                continue;
            }

            $normalized[$key] = is_scalar($value) ? trim((string) $value) : '';
        }

        return $normalized;
    }

    private function buildJudulRingkas(TemplateSurat $template, array $normalizedInput): string
    {
        if (! empty($normalizedInput['hal'])) {
            return $template->nama_template . ' - ' . $normalizedInput['hal'];
        }

        if (! empty($normalizedInput['nama'])) {
            return $template->nama_template . ' - ' . $normalizedInput['nama'];
        }

        foreach ($normalizedInput as $value) {
            if (is_array($value) && count($value) > 0 && ! empty($value[0]['nama'])) {
                $first = $value[0]['nama'];
                $extra = count($value) > 1 ? ' (+' . (count($value) - 1) . ' pegawai)' : '';
                return $template->nama_template . ' - ' . $first . $extra;
            }
        }

        return $template->nama_template;
    }

    private function resolveAbsoluteImageSrc(?string $absolutePath, ?string $publicUrl, bool $embedAsDataUri): ?string
    {
        if (! $absolutePath && ! $publicUrl) {
            return null;
        }

        if (! $embedAsDataUri) {
            return $publicUrl;
        }

        if (! $absolutePath || ! is_file($absolutePath)) {
            return null;
        }

        $bytes = file_get_contents($absolutePath);
        if ($bytes === false) {
            return null;
        }

        $mime = mime_content_type($absolutePath) ?: 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode($bytes);
    }

    private function resolvePublicAssetSrc(?string $storagePath, ?string $publicUrl, bool $embedAsDataUri): ?string
    {
        if (! $storagePath) {
            return null;
        }

        if (! $embedAsDataUri) {
            return $publicUrl;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($storagePath)) {
            return null;
        }

        $bytes = $disk->get($storagePath);
        $mime = $disk->mimeType($storagePath) ?: 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode($bytes);
    }
}
