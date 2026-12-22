<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplateSurat;
use App\Services\PengaturanInstansiService;
use App\Services\TemplateSuratService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TemplateSuratController extends Controller
{
    public function __construct(
        private readonly TemplateSuratService $templateService,
        private readonly PengaturanInstansiService $instansiService
    ) {
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $kategori = $request->string('kategori')->toString();

        return view('admin.template.index', [
            'templates' => $this->templateService->paginateForAdmin($search, $kategori),
            'categories' => $this->templateService->categories(false),
            'search' => $search,
            'kategori' => $kategori,
        ]);
    }

    public function create(): View
    {
        $defaultSchema = [
            ['key' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true, 'autofill' => 'nama', 'placeholder' => 'Nama pegawai'],
            ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => true, 'autofill' => 'nip', 'placeholder' => 'Nomor Induk Pegawai'],
            ['key' => 'jabatan', 'label' => 'Jabatan', 'type' => 'text', 'required' => true, 'autofill' => 'jabatan', 'placeholder' => 'Jabatan pegawai'],
            ['key' => 'keperluan', 'label' => 'Keperluan / Uraian', 'type' => 'textarea', 'required' => true, 'placeholder' => 'Tuliskan uraian surat'],
        ];

        $defaultHtml = '<div class="surat-judul-tengah"><p class="surat-judul-utama"><u>JUDUL SURAT</u></p><p class="surat-judul-nomor">Nomor: {{nomor_surat}}</p></div><p>Yang bertanda tangan di bawah ini menerangkan bahwa {{nama}} (NIP. {{nip}}), jabatan {{jabatan}}, mengajukan keperluan: {{keperluan}}.</p><p>Demikian surat ini dibuat untuk dipergunakan sebagaimana mestinya.</p>';

        $template = new TemplateSurat([
            'kategori' => 'Kepegawaian',
            'isi_template_html' => $defaultHtml,
            'skema_form_json' => $defaultSchema,
            'tampilkan_kop' => true,
            'tampilkan_ttd' => true,
            'status_aktif' => true,
            'urutan' => 10,
        ]);

        return view('admin.template.form', [
            'template' => $template,
            'isEdit' => false,
            'systemPlaceholders' => $this->templateService->systemPlaceholders(),
            'instansi' => $this->instansiService->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $this->templateService->create($validated);

        return redirect()
            ->route('admin.template.index')
            ->with('status', 'Template surat baru berhasil ditambahkan.');
    }

    public function edit(TemplateSurat $template): View
    {
        return view('admin.template.form', [
            'template' => $template,
            'isEdit' => true,
            'systemPlaceholders' => $this->templateService->systemPlaceholders(),
            'instansi' => $this->instansiService->get(),
        ]);
    }

    public function update(Request $request, TemplateSurat $template): RedirectResponse
    {
        $validated = $this->validatePayload($request, $template->id);
        $this->templateService->update($template, $validated);

        return redirect()
            ->route('admin.template.index')
            ->with('status', 'Template surat berhasil diperbarui.');
    }

    public function toggleStatus(TemplateSurat $template): RedirectResponse
    {
        $updated = $this->templateService->toggleStatus($template);
        $pesan = $updated->status_aktif
            ? 'Template surat diaktifkan kembali.'
            : 'Template surat dinonaktifkan dari katalog pegawai.';

        return redirect()
            ->route('admin.template.index')
            ->with('status', $pesan);
    }

    public function destroy(TemplateSurat $template): RedirectResponse
    {
        $deleted = $this->templateService->delete($template);

        if (! $deleted) {
            return redirect()
                ->route('admin.template.index')
                ->with('error', 'Template tidak dapat dihapus karena sudah dipakai pada arsip surat. Nonaktifkan template jika tidak ingin digunakan lagi.');
        }

        return redirect()
            ->route('admin.template.index')
            ->with('status', 'Template surat berhasil dihapus.');
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'kode_surat' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('template_surat', 'kode_surat')->ignore($ignoreId)],
            'nama_template' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'max:80'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'isi_template_html' => ['required', 'string'],
            'skema_form_json' => ['required', 'string'],
            'format_nomor_override' => ['nullable', 'string', 'max:120'],
            'ukuran_kertas_override' => ['nullable', 'in:A4,F4'],
            'tampilkan_kop' => ['nullable', 'boolean'],
            'tampilkan_ttd' => ['nullable', 'boolean'],
            'status_aktif' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'kode_surat.required' => 'Kode surat wajib diisi.',
            'kode_surat.regex' => 'Kode surat hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.',
            'kode_surat.unique' => 'Kode surat sudah digunakan template lain.',
            'nama_template.required' => 'Nama template wajib diisi.',
            'kategori.required' => 'Kategori template wajib diisi.',
            'isi_template_html.required' => 'Isi template surat wajib diisi.',
        ]);

        $decodedSchema = json_decode($validated['skema_form_json'], true);
        if (! is_array($decodedSchema)) {
            $decodedSchema = [];
        }

        $validated['skema_form_json'] = $decodedSchema;
        $validated['tampilkan_kop'] = $request->boolean('tampilkan_kop');
        $validated['tampilkan_ttd'] = $request->boolean('tampilkan_ttd');
        $validated['status_aktif'] = $request->boolean('status_aktif');
        $validated['urutan'] = (int) ($validated['urutan'] ?? 0);
        $validated['format_nomor_override'] = ($validated['format_nomor_override'] ?? null) ?: null;
        $validated['ukuran_kertas_override'] = ($validated['ukuran_kertas_override'] ?? null) ?: null;

        return $validated;
    }
}
