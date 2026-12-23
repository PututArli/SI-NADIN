<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Models\User;
use App\Services\ArsipSuratService;
use App\Services\KabarSuratService;
use App\Services\NomorSuratService;
use App\Services\PegawaiService;
use App\Services\PengaturanInstansiService;
use App\Services\Security\SecurityAuditService;
use App\Services\SuratGeneratorService;
use App\Services\TemplateSuratService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuratController extends Controller
{
    public function __construct(
        private readonly TemplateSuratService $templateService,
        private readonly PegawaiService $pegawaiService,
        private readonly PengaturanInstansiService $instansiService,
        private readonly NomorSuratService $nomorSuratService,
        private readonly SuratGeneratorService $generatorService,
        private readonly ArsipSuratService $arsipService,
        private readonly KabarSuratService $kabarService,
        private readonly SecurityAuditService $auditService
    ) {
    }

    public function katalog(Request $request): View
    {
        $search = $this->saringan($request, 'search');
        $kategori = $this->saringan($request, 'kategori');

        return view('surat.katalog', [
            'templates' => $this->templateService->catalogForUser($search, $kategori),
            'categories' => $this->templateService->categories(true),
            'search' => $search,
            'kategori' => $kategori,
        ]);
    }

    public function create(Request $request, TemplateSurat $template): View
    {
        $user = $request->user();
        $this->pastikanTemplateAktif($user, $template);

        $sumber = $request->filled('duplikat') ? RiwayatSurat::query()->find((int) $request->input('duplikat')) : null;
        if ($sumber && ($sumber->template_id !== $template->id || ! $this->arsipService->canAccess($user, $sumber))) {
            $sumber = null;
        }

        return $this->formulir($request, $template, now()->toDateString(), [
            'duplikatSumber' => $sumber,
            'initialData' => $sumber
                ? $this->generatorService->extractDuplicatePayload($sumber)['data_input']
                : $this->dataPegawai($user, $template),
            'selectedPegawaiId' => $sumber ? $sumber->pegawai_id : $user->pegawai_id,
        ], $sumber?->ukuran_kertas);
    }

    public function edit(Request $request, RiwayatSurat $riwayat): View|RedirectResponse
    {
        if ($tolak = $this->tolakPerubahan($request->user(), $riwayat)) {
            return $tolak;
        }

        $data = $this->generatorService->extractDuplicatePayload($riwayat)['data_input'];

        return $this->formulir($request, $riwayat->template, $riwayat->tanggal_surat->toDateString(), [
            'surat' => $riwayat,
            'initialData' => $data,
            'selectedPegawaiId' => $riwayat->pegawai_id,
            'nomorManual' => $data[SuratGeneratorService::KUNCI_NOMOR_MANUAL] ?? '',
        ], $riwayat->ukuran_kertas);
    }

    public function previewNomor(Request $request, TemplateSurat $template): JsonResponse
    {
        $this->pastikanTemplateAktif($request->user(), $template);
        $tanggal = Carbon::parse($this->saringanTanggal($request, 'tanggal') ?: now()->toDateString());

        return response()->json($this->nomorSuratService->generatePreview($template, $this->instansiService->get(), $tanggal));
    }

    public function store(Request $request, TemplateSurat $template): RedirectResponse
    {
        $this->pastikanTemplateAktif($request->user(), $template);

        return $this->simpan($request, $template);
    }

    public function update(Request $request, RiwayatSurat $riwayat): RedirectResponse
    {
        return $this->tolakPerubahan($request->user(), $riwayat)
            ?? $this->simpan($request, $riwayat->template, $riwayat);
    }

    private function simpan(Request $request, TemplateSurat $template, ?RiwayatSurat $lama = null): RedirectResponse
    {
        $user = $request->user();
        // Pengajuan yang sudah terkirim tidak bisa ditarik kembali menjadi draf.
        $draf = $request->input('aksi_export') === 'draf' && (! $lama || $lama->isDraft());
        $validated = $this->periksaIsian($request, $template, $draf);

        $riwayat = $this->generatorService->createAndArchive(
            $user,
            $template,
            $validated['data'] ?? [],
            Carbon::parse($validated['tanggal_surat'] ?? now()->toDateString()),
            $user->isAdmin() ? ($validated['nomor_surat_manual'] ?? null) : null,
            isset($validated['pegawai_id']) ? (int) $validated['pegawai_id'] : null,
            $validated['ukuran_kertas'],
            $lama,
            $draf
        );

        if ($draf) {
            return redirect()
                ->route('surat.edit', $riwayat)
                ->with('status', 'Draf tersimpan. Buka lagi kapan saja dari menu Arsip.');
        }

        $catatan = ['riwayat_id' => $riwayat->id, 'objek' => $riwayat->nomor_surat . ' (' . $template->nama_template . ')'];

        if ($riwayat->isPending()) {
            $this->kabarService->pengajuanMasuk($riwayat);
            $this->auditService->record('surat_submitted', $request, $catatan);

            return redirect()
                ->route('arsip.show', $riwayat)
                ->with('status', 'Pengajuan terkirim ke Tata Usaha. Surat bisa dicetak dan diunduh setelah disetujui.');
        }

        $this->auditService->record('surat_issued', $request, $catatan);
        $aksi = $validated['aksi_export'] ?? 'simpan';
        if ($aksi === 'print') {
            return redirect()->route('arsip.print', $riwayat);
        }

        $tujuan = redirect()->route('arsip.show', $riwayat);
        $status = 'Surat terbit dengan nomor ' . $riwayat->nomor_surat . '.';
        if ($aksi === 'pdf' || $aksi === 'docx') {
            return $tujuan
                ->with('unduh', $aksi)
                ->with('status', $status . ' Unduhan ' . strtoupper($aksi) . ' dimulai otomatis.');
        }

        return $tujuan->with('status', $status);
    }

    /** @param array<string, mixed> $isi */
    private function formulir(Request $request, TemplateSurat $template, string $tanggal, array $isi, ?string $ukuranKertas): View
    {
        $instansi = $this->instansiService->get();

        return view('surat.create', $isi + [
            'template' => $template,
            'instansi' => $instansi,
            'surat' => null,
            'duplikatSumber' => null,
            'nomorManual' => '',
            'pegawaiList' => $this->pegawaiService->allActive(),
            'tanggalDefault' => $tanggal,
            'previewNomor' => $this->nomorSuratService->generatePreview($template, $instansi, Carbon::parse($tanggal)),
            'ukuranKertasDefault' => $ukuranKertas ?: $this->generatorService->resolvePaperSize($template, $instansi),
            'logoUrl' => $instansi->logoUrl(),
            'userPegawaiId' => $request->user()->pegawai_id,
            'perluPersetujuan' => $instansi->wajib_persetujuan_admin && ! $request->user()->isAdmin(),
        ]);
    }

    /** @return array<string, string> */
    private function dataPegawai(User $user, TemplateSurat $template): array
    {
        $data = [];
        foreach (($template->skema_form_json ?? []) as $field) {
            $sumber = $field['autofill'] ?? '';
            if ($sumber !== '' && isset($user->pegawai?->{$sumber})) {
                $data[$field['key']] = (string) $user->pegawai->{$sumber};
            }
        }

        return $data;
    }

    private function pastikanTemplateAktif(User $user, TemplateSurat $template): void
    {
        if (! $template->status_aktif && ! $user->isAdmin()) {
            abort(404);
        }
    }

    private function tolakPerubahan(User $user, RiwayatSurat $riwayat): ?RedirectResponse
    {
        if (! $this->arsipService->canAccess($user, $riwayat)) {
            abort(403, 'Anda tidak memiliki izin mengubah surat ini.');
        }

        $alasan = match (true) {
            $riwayat->isApproved() => 'Surat ini sudah terbit, jadi isinya tidak bisa diubah lagi. Pakai Buat Serupa untuk membuat surat baru dari isian yang sama.',
            $riwayat->user_id !== $user->id => 'Isi surat hanya bisa diubah oleh pembuatnya. Tolak pengajuan ini dengan alasan supaya pembuatnya memperbaiki.',
            ! $riwayat->template->status_aktif && ! $user->isAdmin() => 'Template surat ini sudah dinonaktifkan Tata Usaha, jadi isinya tidak bisa diubah lagi.',
            default => null,
        };
        if ($alasan === null) {
            return null;
        }

        return redirect()
            ->route($riwayat->isDraft() ? 'arsip.index' : 'arsip.show', $riwayat->isDraft() ? [] : $riwayat)
            ->with('error', $alasan);
    }

    private function periksaIsian(Request $request, TemplateSurat $template, bool $draf): array
    {
        $rules = [
            'tanggal_surat' => [$draf ? 'nullable' : 'required', 'date_format:Y-m-d'],
            'ukuran_kertas' => ['required', 'in:A4,F4'],
            'pegawai_id' => ['nullable', 'integer', 'exists:pegawai,id'],
            'nomor_surat_manual' => ['nullable', 'string', 'max:120'],
            'aksi_export' => ['nullable', 'in:simpan,draf,pdf,docx,print'],
            'data' => ['nullable', 'array'],
        ];
        $messages = [
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'ukuran_kertas.in' => 'Ukuran kertas harus A4 atau F4.',
        ];

        $labels = collect($template->skema_form_json ?? [])->pluck('label', 'key');
        $attributes = $labels->mapWithKeys(fn (?string $label, string $key): array => ['data.' . $key => $label ?: $key])->all();

        foreach (($template->skema_form_json ?? []) as $field) {
            $key = $field['key'] ?? '';
            if ($key === '') {
                continue;
            }

            $type = $field['type'] ?? 'text';
            $required = ! $draf && ($field['required'] ?? false);
            $label = $field['label'] ?? $key;

            if ($type === 'pegawai_multi') {
                $rules['data.' . $key] = $required ? ['required', 'array', 'min:1'] : ['nullable', 'array'];
                $messages['data.' . $key . '.required'] = $label . ' minimal memilih 1 pegawai.';
                $messages['data.' . $key . '.min'] = $label . ' minimal memilih 1 pegawai.';
                $rules['data.' . $key . '.*'] = ['integer', 'exists:pegawai,id'];
                $messages['data.' . $key . '.*'] = 'Ada pegawai pada ' . $label . ' yang datanya sudah dihapus. Hapus dari daftar, lalu pilih lagi.';
                continue;
            }

            $rules['data.' . $key] = [$required ? 'required' : 'nullable', ...match ($type) {
                'date' => ['date_format:Y-m-d'],
                'number' => ['numeric', 'min:1', 'max:999999999999'],
                'select' => [Rule::in($field['options'] ?? [])],
                'textarea' => ['string', 'max:10000'],
                default => ['string', 'max:500'],
            }];
            $messages['data.' . $key . '.required'] = $label . ' wajib diisi.';
        }

        if (! $draf && $labels->has('tanggal_mulai') && $labels->has('tanggal_selesai')) {
            $rules['data.tanggal_selesai'][] = 'after_or_equal:data.tanggal_mulai';
            $messages['data.tanggal_selesai.after_or_equal'] = $labels['tanggal_selesai'] . ' tidak boleh lebih awal dari ' . $labels['tanggal_mulai'] . '.';
        }

        return $request->validate($rules, $messages, $attributes);
    }
}
