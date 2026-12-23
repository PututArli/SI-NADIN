<?php

namespace App\Services\Export;

use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
use App\Services\SuratGeneratorService;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Facades\Storage;
use App\Support\BentukNaskah;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\Element\Cell;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\Style\Table;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocxExportService
{
    public function __construct(
        private readonly SuratGeneratorService $generatorService
    ) {
    }

    public function download(RiwayatSurat $riwayat): BinaryFileResponse
    {
        $path = $this->generateTempFile($riwayat);
        $filename = $this->buildFilename($riwayat);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    public function generateTempFile(RiwayatSurat $riwayat): string
    {
        $riwayat->loadMissing(['template', 'pegawai', 'user']);
        [$instansi, $template] = $this->generatorService->pengaturanUntuk($riwayat);
        $ukuranKertas = $this->generatorService->resolvePaperSize($template, $instansi, $riwayat->ukuran_kertas);

        if (! class_exists(\ZipArchive::class)) {
            Settings::setZipClass(Settings::PCLZIP);
        }
        Settings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName($instansi->fontUntuk($template));
        $phpWord->setDefaultFontSize(12);
        $phpWord->setDefaultParagraphStyle([
            'spaceAfter' => 120,
            'lineHeight' => 1.15,
        ]);

        $sectionStyle = [
            'pageSizeW' => $ukuranKertas === 'F4' ? 12189 : 11906,
            'pageSizeH' => $ukuranKertas === 'F4' ? 18709 : 16838,
            'marginTop' => 1134,
            'marginBottom' => 1417,
            'marginLeft' => 1701,
            'marginRight' => 1134,
        ];

        $section = $phpWord->addSection($sectionStyle);
        $bentuk = BentukNaskah::untuk($template->jenis_naskah);

        if ($template->tampilkan_kop) {
            $this->appendKopSurat($section, $instansi, $bentuk['kop']);
        }

        $this->appendHtmlContent($section, (string) $riwayat->hasil_html);

        if ($template->tampilkan_ttd) {
            $this->appendSignatureBlock(
                $section,
                $instansi,
                $this->generatorService->formatTanggalIndonesia($riwayat->tanggal_surat->toDateString()),
                $riwayat,
                $bentuk
            );
        }

        $this->appendTembusan($section, BentukNaskah::daftarTembusan($riwayat->data_input_json['tembusan'] ?? null));
        $this->appendDocumentFooter($section, $instansi, $riwayat);

        $tempDir = storage_path('app/temp-docx');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $filePath = $tempDir . DIRECTORY_SEPARATOR . 'surat-' . $riwayat->id . '-' . Str::random(8) . '.docx';
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        return $filePath;
    }

    public function buildFilename(RiwayatSurat $riwayat): string
    {
        $slugNomor = Str::slug((string) $riwayat->nomor_surat, '-');
        $slugTemplate = Str::slug((string) ($riwayat->template->nama_template ?? 'surat'), '-');

        return trim($slugTemplate . '-' . $slugNomor, '-') . '.docx';
    }

    private function appendKopSurat(AbstractContainer $section, PengaturanInstansi $instansi, string $kop): void
    {
        $logo = $instansi->logoAbsolutePath();
        $logo = $logo && is_file($logo) ? $logo : null;

        if ($kop === 'lengkap') {
            $table = $section->addTable([
                'borderSize' => 0,
                'borderColor' => 'FFFFFF',
                'borderBottomSize' => 4,
                'borderBottomColor' => '000000',
                'cellMargin' => 60,
                'alignment' => JcTable::CENTER,
            ]);
            $garisBawah = ['valign' => 'center', 'borderBottomSize' => 4, 'borderBottomColor' => '000000'];
            $row = $table->addRow();
            if ($logo) {
                $row->addCell(1450, $garisBawah)->addImage($logo, ['width' => 57, 'alignment' => Jc::CENTER]);
            }
            $this->appendIdentitasKop($row->addCell($logo ? 7850 : 9300, $garisBawah), $instansi, true, true);
        } else {
            if ($logo && $kop !== 'tanpa_logo') {
                $section->addImage($logo, ['width' => 57, 'alignment' => $kop === 'logo_pihak' ? Jc::START : Jc::CENTER]);
            }
            if ($kop !== 'logo_pihak') {
                $this->appendIdentitasKop($section, $instansi, $kop !== 'tengah', false);
            }
        }

        $section->addText('', [], ['spaceAfter' => 120]);
    }

    private function appendIdentitasKop(AbstractContainer $container, PengaturanInstansi $instansi, bool $denganUnit, bool $denganAlamat): void
    {
        $tengah = ['alignment' => Jc::CENTER, 'spaceAfter' => 0, 'lineHeight' => 1.0];

        $container->addText(mb_strtoupper((string) $instansi->nama_instansi), ['size' => 12], $tengah);
        if ($denganUnit && $instansi->sub_instansi) {
            $container->addText(mb_strtoupper((string) $instansi->sub_instansi), ['bold' => true, 'size' => 12], $tengah);
        }
        if ($denganAlamat) {
            $container->addText((string) $instansi->alamat, ['size' => 10], $tengah);
            if ($instansi->kontak) {
                $container->addText((string) $instansi->kontak, ['size' => 10], $tengah);
            }
        }
    }

    private function appendHtmlContent(AbstractContainer $container, string $html): void
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('root') ?: $dom->documentElement;
        if (! $root) {
            return;
        }

        $this->renderChildNodes($container, $root);
    }

    private function renderChildNodes(AbstractContainer $container, DOMNode $parent): void
    {
        foreach ($parent->childNodes as $node) {
            if ($node->nodeType === XML_TEXT_NODE) {
                $text = $this->cleanText($node->textContent);
                if ($text !== '') {
                    $container->addText($text);
                }
                continue;
            }

            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            if ($tag === 'div') {
                $class = $node->getAttribute('class');
                if (str_contains($class, 'surat-ttd-space')) {
                    $container->addText('', [], ['spaceAfter' => 700, 'keepNext' => true]);
                } elseif (str_contains($class, 'surat-ttd-single')) {
                    $row = $container->addTable(['borderSize' => 0, 'borderColor' => 'FFFFFF', 'cellMargin' => 30, 'layout' => Table::LAYOUT_FIXED])
                        ->addRow(null, ['cantSplit' => true]);
                    $row->addCell(4900)->addText('');
                    $this->renderChildNodes($row->addCell(4400), $node);
                } else {
                    if (str_contains($class, 'surat-ttd-block')) {
                        $this->appendJarak($container, 240);
                    }
                    $this->renderChildNodes($container, $node);
                    if (str_contains($class, 'surat-judul-tengah')) {
                        $this->appendJarak($container, 140);
                    }
                }
                continue;
            }

            if (in_array($tag, ['p', 'h1', 'h2', 'h3', 'h4'], true)) {
                $pStyle = $this->paragraphStyleFromElement($node, $tag);
                $baseFont = in_array($tag, ['h1', 'h2', 'h3', 'h4'], true)
                    ? ['bold' => true, 'size' => 13]
                    : [];
                $this->appendParagraf($container, $node, $pStyle, $baseFont);
                continue;
            }

            if ($tag === 'table') {
                $this->appendHtmlTable($container, $node);
                continue;
            }

            if ($tag === 'ol' || $tag === 'ul') {
                $index = 1;
                foreach ($node->childNodes as $li) {
                    if ($li instanceof DOMElement && strtolower($li->tagName) === 'li') {
                        $prefix = $tag === 'ol' ? $index . '. ' : '- ';
                        $this->appendParagraf($container, $li, [
                            'indentation' => ['left' => 360, 'hanging' => 240],
                            'spaceAfter' => 80,
                            'alignment' => Jc::BOTH,
                        ], [], $prefix);
                        $index++;
                    }
                }
                continue;
            }

            if ($tag === 'br') {
                $container->addTextBreak(1);
                continue;
            }

            $this->renderChildNodes($container, $node);
        }
    }

    private function appendHtmlTable(AbstractContainer $container, DOMElement $tableNode): void
    {
        $class = $tableNode->getAttribute('class');
        $isBordered = str_contains($class, 'surat-pegawai-table') || str_contains($class, 'table-bordered');

        $tableStyle = $isBordered
            ? [
                'borderSize' => 6,
                'borderColor' => '333333',
                'cellMargin' => 70,
                'alignment' => JcTable::CENTER,
            ]
            : [
                'borderSize' => 0,
                'borderColor' => 'FFFFFF',
                'cellMargin' => 35,
            ];

        $totalWidth = $container instanceof Cell ? $container->getWidth() - 80 : 9300;
        $table = $container->addTable($tableStyle + ['layout' => Table::LAYOUT_FIXED]);
        $widths = [];

        foreach ($tableNode->getElementsByTagName('tr') as $tr) {
            if ($tr->parentNode !== $tableNode && $tr->parentNode?->parentNode !== $tableNode) {
                continue;
            }

            $cells = [];
            foreach ($tr->childNodes as $cellNode) {
                if ($cellNode instanceof DOMElement && in_array(strtolower($cellNode->tagName), ['td', 'th'], true)) {
                    $cells[] = $cellNode;
                }
            }

            if (count($cells) === 0) {
                continue;
            }

            $row = $table->addRow(null, ['cantSplit' => true]);
            if (count($widths) !== count($cells)) {
                $widths = $this->columnWidths($cells, $totalWidth);
            }

            foreach ($cells as $index => $cellNode) {
                $isHeader = strtolower($cellNode->tagName) === 'th';
                $cellStyle = ['valign' => 'top'];
                if ($isHeader && $isBordered) {
                    $cellStyle['bgColor'] = 'F1F5F9';
                }

                $cell = $row->addCell($widths[$index], $cellStyle);
                $hasBlockChild = false;
                foreach ($cellNode->childNodes as $child) {
                    if ($child instanceof DOMElement && in_array(strtolower($child->tagName), ['p', 'div', 'table', 'ol', 'ul'], true)) {
                        $hasBlockChild = true;
                        break;
                    }
                }

                if ($hasBlockChild) {
                    $this->renderChildNodes($cell, $cellNode);
                } else {
                    $pStyle = $this->paragraphStyleFromElement($cellNode, 'td');
                    $pStyle['spaceAfter'] = 40;
                    $this->appendParagraf($cell, $cellNode, $pStyle, $isHeader ? ['bold' => true] : []);
                }
            }
        }

        // Garis di bawah tabel pada template, misalnya pemisah kepala Nota Dinas dan isinya.
        if (isset($row) && preg_match('/border-bottom\s*:\s*\d*\.?\d+px\s+solid/i', $tableNode->getAttribute('style'))) {
            foreach ($row->getCells() as $cell) {
                $cell->getStyle()->setBorderBottomSize(6)->setBorderBottomColor('000000');
            }
        }

        $this->appendJarak($container, 100);
    }

    private function appendJarak(AbstractContainer $container, int $twips): void
    {
        $container->addText('', [], ['spacing' => $twips, 'spacingLineRule' => 'exact', 'spaceAfter' => 0, 'keepNext' => true]);
    }

    /**
     * Kolom tanpa lebar membagi rata sisa ruang, sama seperti di pratinjau dan PDF.
     *
     * @param list<DOMElement> $cells
     * @return list<int>
     */
    private function columnWidths(array $cells, int $totalWidth): array
    {
        $widths = array_map(static fn (DOMElement $cell): ?int => preg_match('/(?<![-\w])width\s*:\s*(\d+(?:\.\d+)?)%/i', $cell->getAttribute('style'), $m)
            ? (int) round((float) $m[1] / 100 * $totalWidth)
            : null, $cells);
        $kosong = count(array_filter($widths, 'is_null'));
        $sisa = $kosong > 0 ? intdiv(max(0, $totalWidth - array_sum($widths)), $kosong) : 0;

        return array_map(static fn (?int $width): int => max(200, $width ?? $sisa), $widths);
    }

    /** Word merenggangkan baris rata kanan-kiri yang diakhiri ganti baris, jadi tiap baris dibuat paragraf sendiri. */
    private function appendParagraf(AbstractContainer $container, DOMElement $node, array $pStyle, array $fontStyle, string $prefix = ''): void
    {
        $baris = [[]];
        foreach ($node->childNodes as $child) {
            if (strtolower($child->nodeName) === 'br') {
                $baris[] = [];
            } else {
                $baris[array_key_last($baris)][] = $child;
            }
        }

        foreach ($baris as $index => $isi) {
            $style = $pStyle;
            if ($index > 0) {
                unset($style['indentation']['hanging']);
                $style['spaceBefore'] = 0;
            }
            if ($index < array_key_last($baris)) {
                $style['spaceAfter'] = 0;
            }
            $textRun = $container->addTextRun($style);
            if ($index === 0 && $prefix !== '') {
                $textRun->addText($prefix);
            }
            $this->appendInlineNodes($textRun, $node, $fontStyle, $isi);
        }
    }

    /** @param list<DOMNode>|null $children */
    private function appendInlineNodes($textRun, DOMNode $node, array $fontStyle, ?array $children = null): void
    {
        if ($node instanceof DOMElement) {
            $css = $node->getAttribute('style');
            if (preg_match('/text-transform\s*:\s*uppercase/i', $css)) {
                $fontStyle['allCaps'] = true;
            }
            if (preg_match('/font-weight\s*:\s*(bold|[6-9]00)/i', $css)) {
                $fontStyle['bold'] = true;
            }
        }

        foreach ($children ?? $node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $text = $this->inlineText($child);
                if ($text !== '') {
                    $textRun->addText($text, $fontStyle);
                }
                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if ($tag === 'br') {
                $textRun->addTextBreak(1);
                continue;
            }

            $nextStyle = $fontStyle;
            if ($tag === 'strong' || $tag === 'b') {
                $nextStyle['bold'] = true;
            }
            if ($tag === 'em' || $tag === 'i') {
                $nextStyle['italic'] = true;
            }
            if ($tag === 'u') {
                $nextStyle['underline'] = 'single';
            }

            $this->appendInlineNodes($textRun, $child, $nextStyle);
        }
    }

    /** @param array{kaki: string, kapital: bool} $bentuk */
    private function appendSignatureBlock(AbstractContainer $section, PengaturanInstansi $instansi, string $tanggalFormatted, RiwayatSurat $riwayat, array $bentuk): void
    {
        $rapat = ['spaceAfter' => 40, 'keepNext' => true];
        $titik = str_repeat('.', 40);
        $duaPihak = $bentuk['kaki'] === 'penerima_pengirim';

        $section->addText($duaPihak ? 'Diterima tanggal ' . $titik : '', [], ['spaceBefore' => 120, 'spaceAfter' => 140, 'keepNext' => true]);

        $table = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMargin' => 30,
        ]);

        $row = $table->addRow(null, ['cantSplit' => true]);
        $kiri = $row->addCell(4900, ['valign' => 'top']);
        $kanan = $row->addCell(4400, ['valign' => 'top']);

        if ($duaPihak) {
            $kiri->addText('Penerima', [], $rapat);
            $kiri->addText($titik . ',', [], $rapat);
            $kiri->addText('', [], ['spaceAfter' => 680, 'keepNext' => true]);
            $kiri->addText($titik, [], $rapat);
            $kiri->addText('No. Telepon ' . str_repeat('.', 24), [], ['spaceAfter' => 0]);
            $kanan->addText('Pengirim', [], $rapat);
        } else {
            $kiri->addText('');
        }

        $kota = $instansi->kota_instansi ?: 'Bandar Lampung';
        $pembuka = match ($bentuk['kaki']) {
            'tempat_tanggal' => [$kota . ', ' . $tanggalFormatted],
            'ditetapkan' => ['Ditetapkan di ' . $kota, 'pada tanggal ' . $tanggalFormatted],
            'dikeluarkan' => ['Dikeluarkan di ' . $kota, 'pada tanggal ' . $tanggalFormatted],
            default => [],
        };
        foreach ($pembuka as $baris) {
            $kanan->addText($baris, [], $rapat);
        }

        $jabatan = (string) $instansi->jabatan_penandatangan;
        $nama = (string) $instansi->nama_penandatangan;
        $kanan->addText(($bentuk['kapital'] ? mb_strtoupper($jabatan) : $jabatan) . ',', [], ['spaceAfter' => 120, 'keepNext' => true]);
        $this->appendRuangTandaTangan($kanan, $instansi, $riwayat);
        $kanan->addText($bentuk['kapital'] ? mb_strtoupper($nama) : $nama, [], ['spaceAfter' => 0]);
    }

    private function appendRuangTandaTangan(AbstractContainer $cell, PengaturanInstansi $instansi, RiwayatSurat $riwayat): void
    {
        $ttdPath = $instansi->gambar_ttd && Storage::disk('public')->exists($instansi->gambar_ttd)
            ? Storage::disk('public')->path($instansi->gambar_ttd)
            : null;

        if ($riwayat->isApproved() && $instansi->mode_ttd === PengaturanInstansi::MODE_TTD_GAMBAR && $ttdPath && is_file($ttdPath)) {
            $cell->addImage($ttdPath, ['width' => 110, 'height' => 54]);
        } elseif ($riwayat->isApproved() && $instansi->mode_ttd === PengaturanInstansi::MODE_TTD_ELEKTRONIK) {
            $cell->addText(
                'Disetujui melalui SI-NADIN',
                ['italic' => true, 'size' => 9, 'color' => '334155'],
                ['spaceAfter' => 20, 'keepNext' => true]
            );
            $cell->addText(
                'Kode: ' . ($riwayat->kode_verifikasi ?: '-'),
                ['size' => 8.5, 'color' => '475569'],
                ['spaceAfter' => 120, 'keepNext' => true]
            );
        } else {
            $cell->addText('', [], ['spaceAfter' => 680, 'keepNext' => true]);
        }
    }

    /** @param list<string> $tembusan */
    private function appendTembusan(AbstractContainer $section, array $tembusan): void
    {
        if ($tembusan === []) {
            return;
        }

        $section->addText('Tembusan:', ['size' => 11], ['spaceBefore' => 240, 'spaceAfter' => 0, 'keepNext' => true]);
        foreach ($tembusan as $index => $penerima) {
            $section->addText(($index + 1) . '. ' . $penerima, ['size' => 11], ['spaceAfter' => 0]);
        }
    }

    /** Contoh resmi tidak memakai kaki halaman; teks ini hanya untuk mode kode verifikasi internal. */
    private function appendDocumentFooter($section, PengaturanInstansi $instansi, RiwayatSurat $riwayat): void
    {
        if ($instansi->mode_ttd !== PengaturanInstansi::MODE_TTD_ELEKTRONIK) {
            return;
        }

        $footer = $section->addFooter();
        $footer->addText(
            'Dokumen ini disetujui dan diarsipkan melalui SI-NADIN dengan kode verifikasi internal, bukan tanda tangan elektronik tersertifikasi.',
            ['size' => 7.5, 'color' => '334155'],
            ['spaceAfter' => 20, 'lineHeight' => 1.1, 'borderTopSize' => 6, 'borderTopColor' => '64748B']
        );
        $footer->addText(
            'Cek keaslian di ' . route('verifikasi') . ' dengan kode ' . $riwayat->kode_verifikasi,
            ['size' => 7, 'color' => '475569'],
            ['spaceAfter' => 0, 'lineHeight' => 1.1]
        );
    }

    private function paragraphStyleFromElement(DOMElement $node, string $tag): array
    {
        $style = $node->getAttribute('style');
        $class = $node->getAttribute('class');
        $alignment = Jc::START;

        $dalamTandaTangan = false;
        for ($asal = $node; $asal instanceof DOMElement; $asal = $asal->parentNode) {
            $dalamTandaTangan = $dalamTandaTangan || str_contains($asal->getAttribute('class'), 'surat-ttd-block');
        }
        for ($asal = $node; $asal instanceof DOMElement; $asal = $asal->parentNode) {
            if (preg_match('/text-align\s*:\s*(center|right|justify)/i', $asal->getAttribute('style'), $matches)) {
                $alignment = ['center' => Jc::CENTER, 'right' => Jc::END, 'justify' => Jc::BOTH][strtolower($matches[1])];
                break;
            }
            if (str_contains($asal->getAttribute('class'), 'surat-judul')) {
                $alignment = Jc::CENTER;
                break;
            }
        }

        $pStyle = [
            'alignment' => $alignment,
            'keepNext' => $alignment === Jc::CENTER,
            'spaceAfter' => $tag === 'p' ? 110 : 80,
            'lineHeight' => 1.15,
        ];

        if ($dalamTandaTangan) {
            $pStyle['keepNext'] = $node->nextSibling !== null;
        }
        if (preg_match('/(?<![-\w])margin\s*:\s*([^;]+)/i', $style, $matches)) {
            $margin = array_map(static fn (string $nilai): int => (int) $nilai * 15, preg_split('/\s+/', trim($matches[1])) ?: []);
            $pStyle['spaceBefore'] = $margin[0];
            $pStyle['spaceAfter'] = $margin[2] ?? $margin[0];
        }
        if (preg_match('/margin-left\s*:\s*(\d+)px/i', $style, $matches)) {
            $pStyle['indentation'] = ['left' => (int) $matches[1] * 15];
        }
        if (str_contains($class, 'surat-judul-utama')) {
            $pStyle['spaceAfter'] = 30;
            $pStyle['keepNext'] = true;
        }
        if (str_contains($class, 'surat-judul-nomor')) {
            $pStyle['spaceAfter'] = 180;
        }

        return $pStyle;
    }

    /** Spasi di antara potongan teks dipertahankan; hanya tepi awal dan akhir baris yang dirapikan. */
    private function inlineText(DOMNode $node): string
    {
        $text = (string) preg_replace('/\s+/u', ' ', $node->textContent);
        if ($node->previousSibling === null || $node->previousSibling->nodeName === 'br') {
            $text = ltrim($text);
        }

        return $node->nextSibling === null || $node->nextSibling->nodeName === 'br' ? rtrim($text) : $text;
    }

    private function cleanText(string $text): string
    {
        $normalized = preg_replace('/\s+/u', ' ', $text);

        return $normalized === null ? '' : trim($normalized);
    }
}
