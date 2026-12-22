<?php

namespace App\Services\Export;

use App\Models\PengaturanInstansi;
use App\Models\RiwayatSurat;
use App\Services\PengaturanInstansiService;
use App\Services\SuratGeneratorService;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\Element\AbstractContainer;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocxExportService
{
    public function __construct(
        private readonly PengaturanInstansiService $instansiService,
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
        $instansi = $this->instansiService->get();
        $template = $riwayat->template;
        $ukuranKertas = $this->generatorService->resolvePaperSize($template, $instansi, $riwayat->ukuran_kertas);

        if (! class_exists(\ZipArchive::class)) {
            Settings::setZipClass(Settings::PCLZIP);
        }
        Settings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName($instansi->font_dokumen ?: 'Arial');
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

        if ($template->tampilkan_kop) {
            $this->appendKopSurat($section, $instansi);
        }

        $this->appendHtmlContent($section, (string) $riwayat->hasil_html);

        if ($template->tampilkan_ttd) {
            $this->appendSignatureBlock(
                $section,
                $instansi,
                $this->generatorService->formatTanggalIndonesia($riwayat->tanggal_surat->toDateString()),
                $riwayat
            );
        }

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

    private function appendKopSurat(AbstractContainer $section, PengaturanInstansi $instansi): void
    {
        $logoFullPath = $instansi->logoAbsolutePath();

        $table = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'borderBottomSize' => 18,
            'borderBottomColor' => '000000',
            'cellMargin' => 60,
            'alignment' => JcTable::CENTER,
        ]);

        $row = $table->addRow();

        if ($logoFullPath && is_file($logoFullPath)) {
            $logoCell = $row->addCell(1450, ['valign' => 'center']);
            $logoCell->addImage($logoFullPath, [
                'width' => 54,
                'alignment' => Jc::CENTER,
            ]);
            $textCell = $row->addCell(7850, ['valign' => 'center']);
        } else {
            $textCell = $row->addCell(9300, ['valign' => 'center']);
        }

        $textCell->addText(
            strtoupper((string) $instansi->nama_instansi),
            ['bold' => true, 'size' => 13],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 20]
        );

        if ($instansi->sub_instansi) {
            $textCell->addText(
                strtoupper((string) $instansi->sub_instansi),
                ['bold' => true, 'size' => 14],
                ['alignment' => Jc::CENTER, 'spaceAfter' => 30]
            );
        }

        $textCell->addText(
            (string) $instansi->alamat,
            ['size' => 9.5],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 15]
        );

        if ($instansi->kontak) {
            $textCell->addText(
                (string) $instansi->kontak,
                ['size' => 9],
                ['alignment' => Jc::CENTER, 'spaceAfter' => 40]
            );
        }

        $section->addText('', [], ['spaceAfter' => 120]);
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
                    $container->addText('', [], ['spaceAfter' => 700]);
                } else {
                    $this->renderChildNodes($container, $node);
                }
                continue;
            }

            if (in_array($tag, ['p', 'h1', 'h2', 'h3', 'h4'], true)) {
                $pStyle = $this->paragraphStyleFromElement($node, $tag);
                $textRun = $container->addTextRun($pStyle);
                $baseFont = in_array($tag, ['h1', 'h2', 'h3', 'h4'], true)
                    ? ['bold' => true, 'size' => 13]
                    : [];
                $this->appendInlineNodes($textRun, $node, $baseFont);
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
                        $textRun = $container->addTextRun([
                            'indentation' => ['left' => 360, 'hanging' => 240],
                            'spaceAfter' => 80,
                            'alignment' => Jc::BOTH,
                        ]);
                        $textRun->addText($prefix);
                        $this->appendInlineNodes($textRun, $li, []);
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

        $table = $container->addTable($tableStyle);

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
            $totalWidth = 9300;
            $defaultCellWidth = (int) floor($totalWidth / count($cells));

            foreach ($cells as $cellNode) {
                $isHeader = strtolower($cellNode->tagName) === 'th';
                $width = $this->parseWidthTwips($cellNode->getAttribute('style'), $totalWidth, $defaultCellWidth);
                $cellStyle = ['valign' => 'top'];
                if ($isHeader && $isBordered) {
                    $cellStyle['bgColor'] = 'F1F5F9';
                }

                $cell = $row->addCell($width, $cellStyle);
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
                    $textRun = $cell->addTextRun($pStyle);
                    $this->appendInlineNodes($textRun, $cellNode, $isHeader ? ['bold' => true] : []);
                }
            }
        }

        $container->addText('', [], ['spaceAfter' => 80]);
    }

    private function appendInlineNodes($textRun, DOMNode $node, array $fontStyle): void
    {
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $text = $this->cleanText($child->textContent);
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

    private function appendSignatureBlock(AbstractContainer $section, PengaturanInstansi $instansi, string $tanggalFormatted, RiwayatSurat $riwayat): void
    {
        $section->addText('', [], ['spaceAfter' => 140]);

        $table = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMargin' => 30,
        ]);

        $row = $table->addRow(null, ['cantSplit' => true]);
        $row->addCell(5000);
        $sigCell = $row->addCell(4300, ['valign' => 'top']);

        $sigCell->addText(
            ($instansi->kota_instansi ?: 'Bandar Lampung') . ', ' . $tanggalFormatted,
            [],
            ['spaceAfter' => 40, 'keepNext' => true]
        );
        $sigCell->addText(
            (string) $instansi->jabatan_penandatangan . ',',
            [],
            ['spaceAfter' => 120, 'keepNext' => true]
        );

        $ttdPath = $instansi->gambar_ttd && Storage::disk('public')->exists($instansi->gambar_ttd)
            ? Storage::disk('public')->path($instansi->gambar_ttd)
            : null;

        if ($riwayat->isApproved() && $instansi->mode_ttd === PengaturanInstansi::MODE_TTD_GAMBAR && $ttdPath && is_file($ttdPath)) {
            $sigCell->addImage($ttdPath, [
                'width' => 110,
                'height' => 54,
            ]);
        } elseif ($riwayat->isApproved() && $instansi->mode_ttd === PengaturanInstansi::MODE_TTD_ELEKTRONIK) {
            $sigCell->addText(
                'Ditandatangani secara elektronik',
                ['italic' => true, 'size' => 9, 'color' => '334155'],
                ['spaceAfter' => 20, 'keepNext' => true]
            );
            $sigCell->addText(
                'Kode: ' . ($riwayat->kode_verifikasi ?: '-'),
                ['size' => 8.5, 'color' => '475569'],
                ['spaceAfter' => 120, 'keepNext' => true]
            );
        } else {
            $sigCell->addText('', [], ['spaceAfter' => 680, 'keepNext' => true]);
        }

        $sigCell->addText(
            (string) $instansi->nama_penandatangan,
            ['bold' => false],
            ['spaceAfter' => 30, 'keepNext' => true]
        );
        if ($instansi->nip_penandatangan) {
            $sigCell->addText(
                'NIP ' . $instansi->nip_penandatangan,
                [],
                ['spaceAfter' => 0]
            );
        }
    }

    private function appendDocumentFooter($section, PengaturanInstansi $instansi, RiwayatSurat $riwayat): void
    {
        $footer = $section->addFooter();
        $table = $footer->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'borderTopSize' => 6,
            'borderTopColor' => '64748B',
            'cellMarginTop' => 60,
            'cellMarginBottom' => 0,
            'cellMarginLeft' => 0,
            'cellMarginRight' => 0,
        ]);
        $row = $table->addRow();
        $cell = $row->addCell(9300);

        if (($instansi->mode_ttd ?: PengaturanInstansi::MODE_TTD_MANUAL) === PengaturanInstansi::MODE_TTD_ELEKTRONIK) {
            $cell->addText(
                'Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).',
                ['size' => 7.5, 'color' => '334155'],
                ['spaceAfter' => 20, 'lineHeight' => 1.1]
            );
            $meta = 'Sesuai UU ITE Nomor 11 Tahun 2008 Pasal 5 ayat (1) | Laman: lampung.kemenkum.go.id';
            if ($riwayat->kode_verifikasi) {
                $meta .= ' | Kode Verifikasi: ' . $riwayat->kode_verifikasi;
            }
            $cell->addText(
                $meta,
                ['size' => 7, 'color' => '475569'],
                ['spaceAfter' => 0, 'lineHeight' => 1.1]
            );
        } else {
            $line = trim(implode(' | ', array_filter([
                $instansi->sub_instansi ?: $instansi->nama_instansi,
                $instansi->alamat,
                $instansi->kontak,
            ])));
            $cell->addText(
                $line,
                ['size' => 7.5, 'color' => '475569'],
                ['alignment' => Jc::CENTER, 'spaceAfter' => 0]
            );
        }
    }

    private function paragraphStyleFromElement(DOMElement $node, string $tag): array
    {
        $style = $node->getAttribute('style');
        $class = $node->getAttribute('class');
        $alignment = Jc::START;

        if (str_contains($style, 'text-align: center') || str_contains($class, 'surat-judul')) {
            $alignment = Jc::CENTER;
        } elseif (str_contains($style, 'text-align: right')) {
            $alignment = Jc::END;
        } elseif (str_contains($style, 'text-align: justify')) {
            $alignment = Jc::BOTH;
        }

        $pStyle = [
            'alignment' => $alignment,
            'spaceAfter' => $tag === 'p' ? 110 : 80,
            'lineHeight' => 1.15,
        ];

        if (str_contains($class, 'surat-judul-utama')) {
            $pStyle['spaceAfter'] = 30;
            $pStyle['keepNext'] = true;
        }
        if (str_contains($class, 'surat-judul-nomor')) {
            $pStyle['spaceAfter'] = 180;
        }

        return $pStyle;
    }

    private function parseWidthTwips(string $style, int $totalWidth, int $defaultWidth): int
    {
        if (preg_match('/width\s*:\s*(\d+(?:\.\d+)?)%/i', $style, $matches)) {
            $percent = max(5, min(100, (float) $matches[1]));
            return (int) round(($percent / 100) * $totalWidth);
        }

        return $defaultWidth;
    }

    private function cleanText(string $text): string
    {
        $normalized = preg_replace('/\s+/u', ' ', $text);

        return $normalized === null ? '' : trim($normalized);
    }
}
