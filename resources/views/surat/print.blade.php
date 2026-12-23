@php($adaKaki = str_contains((string) $documentHtml, 'surat-doc-footer'))
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak {{ $riwayat->nomor_surat }} | SI-NADIN</title>
    <style>
        @page {
            size: {{ $riwayat->ukuran_kertas === 'F4' ? '215mm 330mm' : 'A4 portrait' }};
            margin: 20mm 20mm {{ $adaKaki ? '12mm' : '25mm' }} 30mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            background: #ECEEF2;
            color: #111827;
            font-family: {!! $fontNaskah !!};
            font-size: 12pt;
            line-height: 1.45;
        }
        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #FFFFFF;
            border-bottom: 1px solid #E5E7EB;
            padding: 10px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif;
        }
        .print-toolbar-title {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            overflow-wrap: anywhere;
        }
        .print-toolbar-sub {
            font-size: 12px;
            color: #52525B;
        }
        .print-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .btn-print-primary,
        .btn-print-secondary {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            padding: 0 16px;
            border: 1px solid #1E3A5F;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-print-primary {
            background: #1E3A5F;
            color: #FFFFFF;
        }
        .btn-print-primary:hover {
            background: #162C48;
        }
        .btn-print-primary:active {
            background: #0F1F34;
        }
        .btn-print-secondary {
            border-color: #8B929E;
            background: #FFFFFF;
            color: #111827;
        }
        .btn-print-secondary:hover {
            background: #F4F4F5;
        }
        .btn-print-secondary:active {
            background: #E4E4E7;
        }
        .btn-print-primary:focus-visible,
        .btn-print-secondary:focus-visible,
        .print-stage:focus-visible {
            outline: 3px solid #1E3A5F;
            outline-offset: 2px;
        }
        .print-stage {
            padding: 24px 16px 40px;
            overflow-x: auto;
        }
        .print-paper {
            display: flex;
            flex-direction: column;
            background: #FFFFFF;
            width: {{ $riwayat->ukuran_kertas === 'F4' ? '215mm' : '210mm' }};
            min-height: {{ $riwayat->ukuran_kertas === 'F4' ? '330mm' : '297mm' }};
            margin: 0 auto;
            padding: 20mm 20mm 16mm 30mm;
            box-shadow: 0 2px 14px rgba(17, 24, 39, 0.1);
        }
        .surat-kop-wrap {
            border-bottom: 0.5pt solid #000000;
            padding-bottom: 6px;
            margin-bottom: 16px;
        }
        .surat-kop-tengah {
            text-align: center;
            margin-bottom: 16px;
        }
        .surat-kop-tengah .surat-kop-logo {
            margin: 0 auto 8px auto;
        }
        .surat-kop-logo-kiri {
            width: 90px;
        }
        .surat-kop-table,
        .surat-meta-table,
        .surat-identitas-table,
        .surat-bagian-table,
        .surat-ttd-dual {
            width: 100%;
            border-collapse: collapse;
        }
        .surat-kop-logo {
            width: 76px;
            height: auto;
            max-height: 87px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }
        .surat-kop-title {
            font-size: 12pt;
            font-weight: 400;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.25;
        }
        .surat-kop-subtitle {
            font-size: 12pt;
            font-weight: 700;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.25;
        }
        .surat-kop-address {
            font-size: 10pt;
            margin: 2px 0 0 0;
            line-height: 1.25;
        }
        .surat-body p {
            margin: 0 0 8px 0;
        }
        .surat-body ol {
            list-style-type: decimal;
            padding-left: 1.35em;
            margin: 0 0 8px 0;
        }
        .surat-body ul {
            list-style-type: disc;
            padding-left: 1.35em;
            margin: 0 0 8px 0;
        }
        .surat-judul-tengah {
            text-align: center;
            margin: 6px 0 16px 0;
            page-break-after: avoid;
        }
        .surat-judul-utama {
            font-size: 12pt;
            font-weight: 400;
            margin: 0;
        }
        .surat-judul-nomor {
            font-size: 12pt;
            margin: 3px 0 0 0;
        }
        .surat-meta-table td,
        .surat-identitas-table td,
        .surat-bagian-table td {
            padding: 2px 4px 2px 0;
            vertical-align: top;
        }
        .surat-identitas-table {
            margin: 6px 0 8px 18px;
            width: calc(100% - 18px);
        }
        .surat-pegawai-table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0 10px 0;
            font-size: 10.5pt;
        }
        .surat-pegawai-table th,
        .surat-pegawai-table td {
            border: 1px solid #000000;
            padding: 5px 7px;
            vertical-align: top;
        }
        .surat-pegawai-table th {
            background: #F4F4F5;
            font-weight: 700;
            text-align: left;
        }
        .surat-ttd-block {
            margin-top: 24px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .surat-ttd-single {
            width: 48%;
            margin-left: auto;
        }
        .surat-ttd-space {
            height: 62px;
        }
        .surat-ttd-img-wrap {
            margin: 6px 0;
        }
        .surat-ttd-img {
            max-width: 150px;
            max-height: 64px;
            object-fit: contain;
            display: block;
        }
        .surat-tembusan {
            page-break-inside: avoid;
            break-inside: avoid;
            margin-top: 18px;
            font-size: 11pt;
        }
        .surat-tembusan p {
            margin: 0;
        }
        .surat-tembusan ol {
            list-style-type: decimal;
            margin: 0;
            padding-left: 1.5em;
        }
        .surat-tte-box {
            margin: 8px 0 10px 0;
            padding: 6px 10px;
            border: 1px solid #1E3A5F;
            display: inline-block;
            font-size: 8.5pt;
            line-height: 1.35;
        }
        .surat-tte-label {
            font-weight: 700;
            color: #1E3A5F;
        }
        .surat-tte-meta {
            font-family: monospace;
            color: #334155;
        }
        .surat-doc-footer {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid #64748B;
            font-size: 7.5pt;
            line-height: 1.35;
            color: #334155;
            break-inside: avoid;
        }
        .surat-doc-footer-content {
            margin-top: 24px;
        }
        .surat-doc-footer p {
            margin: 0;
        }
        .surat-doc-footer-meta {
            margin-top: 2px;
            font-size: 7pt;
            color: #475569;
        }
        .print-ruang-kaki {
            display: none;
        }
        @media print {
            body {
                background: #FFFFFF;
            }
            .print-toolbar {
                display: none !important;
            }
            .print-stage {
                padding: 0;
                overflow: visible;
            }
            .print-paper {
                width: auto;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
            @if ($adaKaki)
                /* Kaki surat menempel di bawah tiap halaman, seperti di PDF. Ruangnya dicadangkan lewat
                   kaki tabel yang berulang, jadi isi tetap berhenti 25 mm (12 + 13) dari tepi kertas. */
                .print-paper {
                    display: table;
                    width: 100%;
                }
                .print-ruang-kaki {
                    display: table-footer-group;
                    break-inside: avoid;
                }
                .print-ruang-kaki div {
                    height: 13mm;
                }
                .surat-doc-footer {
                    position: fixed;
                    right: 0;
                    bottom: 0;
                    left: 0;
                    margin: 0;
                }
            @endif
        }
    </style>
</head>
<body>
    <header class="print-toolbar">
        <div>
            <h1 class="print-toolbar-title" style="margin: 0;">{{ $riwayat->nomor_surat }}</h1>
            <div class="print-toolbar-sub">{{ $riwayat->template->nama_template }} ({{ $riwayat->ukuran_kertas }})</div>
        </div>
        <div class="print-actions">
            <a href="{{ route('arsip.show', $riwayat) }}" onclick="event.preventDefault(); location.replace(this.href)" class="btn-print-secondary">Kembali</a>
            <button type="button" onclick="window.print()" class="btn-print-primary">Cetak</button>
        </div>
    </header>

    <main class="print-stage" tabindex="0" aria-label="Isi surat, bisa digulir">
        <div class="print-paper">
            {!! $documentHtml !!}
            @if ($adaKaki)
                <div class="print-ruang-kaki" aria-hidden="true"><div></div></div>
            @endif
        </div>
    </main>

    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () {
                window.print();
            }, 250);
        });
    </script>
</body>
</html>
