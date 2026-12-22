<?php

namespace App\Http\Controllers;

use App\Models\RiwayatSurat;
use App\Models\TemplateSurat;
use App\Services\ArsipSuratService;
use App\Services\Export\DocxExportService;
use App\Services\Export\PdfExportService;
use App\Services\NomorSuratService;
use App\Services\PegawaiService;
use App\Services\PengaturanInstansiService;
use App\Services\SuratGeneratorService;
use App\Services\TemplateSuratService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SuratController extends Controller
{
    public function __construct(
        private readonly TemplateSuratService $templateService,
        private readonly PegawaiService $pegawaiService,
        private readonly PengaturanInstansiService $instansiService,
        private readonly NomorSuratService $nomorSuratService,
        private readonly SuratGeneratorService $generatorService,
        private readonly ArsipSuratService $arsipService,
        private readonly PdfExportService $pdfExportService,
        private readonly DocxExportService $docxExportService
    ) {
    }

    public function katalog(Request $request): View
    {
        $search = $request->string('search')->toString();
        $kategori = $request->string('kategori')->toString();

        return view('surat.katalog', [
            'templates' => $this->templateService->catalogForUser($search, $kategori),
            'categories' => $this->templateService->categories(true),
            'search' => $search,
            'kategori' => $kategori,
        ]);
    }

    public function create(Request $request, TemplateSurat $template): View
    {
        if (! $template->status_aktif && ! $request->user()->isAdmin()) {
            abort(404);
        }

        $instansi = $this->instansiService->get();
        $pegawaiList = $this->pegawaiService->allActive();
        $tanggalDefault = now()->toDateString();
        $previewNomor = $this->nomorSuratService->generatePreview($template, $instansi, Carbon::parse($tanggalDefault));
        $ukuranKertasDefault = $this->generatorService->resolvePaperSize($template, $instansi);

        $initialData = [];
        $selectedPegawaiId = $request->user()->pegawai_id;
        $duplikatSumber = null;

        if ($request->filled('duplikat')) {
            $riwayat = RiwayatSurat::query()->find((int) $request->input('duplikat'));
            if ($riwayat && $riwayat->template_id === $template->id && $this->arsipService->canAccess($request->user(), $riwayat)) {
                $payload = $this->generatorService->extractDuplicatePayload($riwayat);
                $initialData = $payload['data_input'];
                $selectedPegawaiId = $payload['pegawai_id'];
                $ukuranKertasDefault = $payload['ukuran_kertas'] ?: $ukuranKertasDefault;
                $duplikatSumber = $riwayat;
            }
        }

        if (count($initialData) === 0 && $request->user()->pegawai) {
            $p = $request->user()->pegawai;
            foreach (($template->skema_form_json ?? []) as $field) {
                $key = $field['key'] ?? '';
                $autofill = $field['autofill'] ?? '';
                if ($key !== '' && $autofill !== '' && isset($p->{$autofill})) {
                    $initialData[$key] = (string) $p->{$autofill};
                }
            }
        }

        return view('surat.create', [
            'template' => $template,
            'instansi' => $instansi,
            'pegawaiList' => $pegawaiList,
            'tanggalDefault' => $tanggalDefault,
            'previewNomor' => $previewNomor,
            'ukuranKertasDefault' => $ukuranKertasDefault,
            'initialData' => $initialData,
            'selectedPegawaiId' => $selectedPegawaiId,
            'duplikatSumber' => $duplikatSumber,
            'logoUrl' => $instansi->logoUrl(),
            'userPegawaiId' => $request->user()->pegawai_id,
        ]);
    }

    public function previewNomor(Request $request, TemplateSurat $template): JsonResponse
    {
        if (! $template->status_aktif && ! $request->user()->isAdmin()) {
            abort(404);
        }

        $tanggalInput = $request->string('tanggal')->toString();
        try {
            $tanggal = $tanggalInput !== '' ? Carbon::parse($tanggalInput) : now();
        } catch (\Throwable) {
            $tanggal = now();
        }

        $instansi = $this->instansiService->get();
        $preview = $this->nomorSuratService->generatePreview($template, $instansi, $tanggal);

        return response()->json($preview);
    }

    public function store(Request $request, TemplateSurat $template): RedirectResponse|Response|BinaryFileResponse
    {
        if (! $template->status_aktif && ! $request->user()->isAdmin()) {
            abort(404);
        }

        $rules = [
            'tanggal_surat' => ['required', 'date'],
            'ukuran_kertas' => ['required', 'in:A4,F4'],
            'pegawai_id' => ['nullable', 'integer', 'exists:pegawai,id'],
            'nomor_surat_manual' => ['nullable', 'string', 'max:120'],
            'aksi_export' => ['nullable', 'in:simpan,pdf,docx,print'],
            'data' => ['required', 'array'],
        ];

        $messages = [
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'ukuran_kertas.in' => 'Ukuran kertas harus A4 atau F4.',
        ];

        foreach (($template->skema_form_json ?? []) as $field) {
            $key = $field['key'] ?? '';
            if ($key === '') {
                continue;
            }

            $type = $field['type'] ?? 'text';
            $required = (bool) ($field['required'] ?? false);
            $label = $field['label'] ?? $key;

            if ($type === 'pegawai_multi') {
                $rules['data.' . $key] = $required ? ['required', 'array', 'min:1'] : ['nullable', 'array'];
                $messages['data.' . $key . '.required'] = $label . ' minimal memilih 1 pegawai.';
                $messages['data.' . $key . '.min'] = $label . ' minimal memilih 1 pegawai.';
                continue;
            }

            $fieldRules = [$required ? 'required' : 'nullable'];
            if ($type === 'date') {
                $fieldRules[] = 'date';
            } elseif ($type === 'number') {
                $fieldRules[] = 'numeric';
            } else {
                $fieldRules[] = 'string';
            }

            $rules['data.' . $key] = $fieldRules;
            $messages['data.' . $key . '.required'] = $label . ' wajib diisi.';
        }

        $validated = $request->validate($rules, $messages);

        $riwayat = $this->generatorService->createAndArchive(
            $request->user(),
            $template,
            $validated['data'],
            Carbon::parse($validated['tanggal_surat']),
            $request->user()->isAdmin() ? ($validated['nomor_surat_manual'] ?? null) : null,
            isset($validated['pegawai_id']) ? (int) $validated['pegawai_id'] : null,
            $validated['ukuran_kertas']
        );

        if ($riwayat->isPending()) {
            return redirect()
                ->route('arsip.show', $riwayat)
                ->with('status', 'Pengajuan surat berhasil dikirim dan menunggu persetujuan Admin Tata Usaha sebelum dapat dicetak atau diunduh.');
        }

        $aksi = $validated['aksi_export'] ?? 'simpan';

        if ($aksi === 'pdf') {
            return $this->pdfExportService->download($riwayat);
        }

        if ($aksi === 'docx') {
            return $this->docxExportService->download($riwayat);
        }

        if ($aksi === 'print') {
            return redirect()->route('arsip.print', $riwayat);
        }

        return redirect()
            ->route('arsip.show', $riwayat)
            ->with('status', 'Surat berhasil diterbitkan dan disimpan ke arsip dengan nomor ' . $riwayat->nomor_surat . '.');
    }
}
