<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judulDokumen }}</title>
    <style>
        @page {
            margin: 20mm 20mm 30mm 30mm;
        }
        body {
            font-family: {{ $fontFamily ?? 'Helvetica, Arial, sans-serif' }};
            font-size: 12pt;
            line-height: 1.4;
            color: #000000;
            margin: 0;
            padding: 0;
        }
        .surat-kop-wrap {
            border-bottom: 3px solid #000000;
            padding-bottom: 6px;
            margin-bottom: 16px;
        }
        .surat-kop-inner {
            border-bottom: 1px solid #000000;
            padding-bottom: 6px;
            margin-bottom: 2px;
        }
        .surat-kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .surat-kop-logo {
            width: 66px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .surat-kop-title {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.25;
        }
        .surat-kop-subtitle {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0 0 0;
            line-height: 1.25;
        }
        .surat-kop-address {
            font-size: 9.5pt;
            margin: 4px 0 0 0;
            line-height: 1.25;
        }
        .surat-kop-contact {
            font-size: 9pt;
            margin: 2px 0 0 0;
            line-height: 1.25;
        }
        .surat-body p {
            margin: 0 0 8px 0;
        }
        .surat-body ol {
            margin: 0 0 8px 0;
            padding-left: 20px;
        }
        .surat-body ul {
            margin: 0 0 8px 0;
            padding-left: 20px;
        }
        .surat-judul-tengah {
            text-align: center;
            margin: 6px 0 16px 0;
            page-break-after: avoid;
        }
        .surat-judul-utama {
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.04em;
            margin: 0;
        }
        .surat-judul-nomor {
            font-size: 11.5pt;
            margin: 3px 0 0 0;
        }
        .surat-meta-table,
        .surat-identitas-table,
        .surat-bagian-table,
        .surat-ttd-dual {
            width: 100%;
            border-collapse: collapse;
        }
        .surat-meta-table td,
        .surat-identitas-table td,
        .surat-bagian-table td {
            padding: 2px 4px 2px 0;
            vertical-align: top;
        }
        .surat-identitas-table {
            margin: 6px 0 8px 18px;
            width: 96%;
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
            padding: 5px 6px;
            vertical-align: top;
        }
        .surat-pegawai-table th {
            background-color: #F1F5F9;
            font-weight: bold;
            text-align: left;
        }
        .surat-pegawai-table tr {
            page-break-inside: avoid;
        }
        .surat-ttd-block {
            margin-top: 24px;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .surat-ttd-single {
            width: 48%;
            margin-left: 52%;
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
            display: block;
        }
        .surat-tte-box {
            margin: 8px 0 10px 0;
            padding: 5px 8px;
            border: 1px solid #1E3A5F;
            font-size: 8.5pt;
            line-height: 1.3;
        }
        .surat-tte-label {
            font-weight: bold;
            color: #1E3A5F;
        }
        .surat-tte-meta {
            color: #334155;
        }
        .surat-tte-pending {
            margin: 12px 0;
            font-size: 9pt;
            font-style: italic;
            color: #64748B;
        }
        .surat-doc-footer {
            position: fixed;
            bottom: -18mm;
            left: 0;
            right: 0;
            padding-top: 6px;
            border-top: 0.75pt solid #64748B;
            font-size: 7.5pt;
            line-height: 1.3;
            color: #334155;
        }
        .surat-doc-footer p {
            margin: 0;
        }
        .surat-doc-footer-meta {
            margin-top: 2px;
            font-size: 7pt;
            color: #475569;
        }
    </style>
</head>
<body>
    {!! $documentHtml !!}
</body>
</html>
