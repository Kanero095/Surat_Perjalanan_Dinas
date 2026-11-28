<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Ceklis SPM #{{ $document->id }} ({{ $paper }})</title>
    <style>
        @page {
            @if ($paper === 'F4')
                margin: 9mm 11mm 9mm 11mm;
            @else
                margin: 6.5mm 10mm 6.5mm 10mm;
            @endif
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #000000;
            margin: 0;
            padding: 0;
            line-height: 1.2;
        }

        .page-break {
            page-break-after: always;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .check-symbol {
            font-family: "DejaVu Sans", sans-serif;
            font-weight: bold;
        }

        /* =============================================================== */
        /* SURAT 1 STYLES                                                  */
        /* =============================================================== */
        .s1-title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 {{ $paper === 'F4' ? '7px' : '5px' }} 0;
            line-height: 1.3;
            font-size: {{ $paper === 'F4' ? '10.5pt' : '9.5pt' }};
        }

        .s1-kategori-table {
            width: auto;
            margin-bottom: {{ $paper === 'F4' ? '7px' : '5px' }};
        }

        .s1-kategori-table td {
            padding: {{ $paper === 'F4' ? '2px 4px 2px 0' : '1.5px 4px 1.5px 0' }};
            vertical-align: middle;
            font-size: {{ $paper === 'F4' ? '8.5pt' : '8pt' }};
            font-weight: bold;
        }

        .s1-kat-box {
            display: inline-block;
            width: 13px;
            height: 13px;
            line-height: 12px;
            border: 1px solid #000000;
            text-align: center;
            font-size: 9pt;
            font-weight: bold;
        }

        .s1-ceklis-table {
            margin-bottom: {{ $paper === 'F4' ? '7px' : '5px' }};
        }

        .s1-ceklis-table td {
            font-size: {{ $paper === 'F4' ? '8.5pt' : '8pt' }};
            padding: {{ $paper === 'F4' ? '2.8px 3px' : '1.8px 3px' }};
            vertical-align: middle;
            line-height: 1.15;
        }

        .s1-ceklis-no {
            width: 5%;
            text-align: right;
            padding-right: 5px;
        }

        .s1-ceklis-label {
            width: 68%;
        }

        .s1-ceklis-no-right {
            width: 5%;
            text-align: right;
            padding-right: 5px;
        }

        .s1-ceklis-opts {
            width: 22%;
            white-space: nowrap;
        }

        .s1-opt {
            display: inline-block;
            padding: 0 2px;
            border: 1px solid transparent;
            text-decoration: none;
        }

        .s1-opt-selected {
            display: inline-block;
            padding: 0 3px;
            border: 1px solid #000000;
            font-weight: bold;
            text-decoration: none;
        }

        .s1-opt-sep {
            margin: 0 1px;
        }

        /* Status boxes (3 kotak kecil rata kanan) */
        .status-wrapper-table {
            margin-bottom: {{ $paper === 'F4' ? '8px' : '6px' }};
        }

        .status-box-table {
            width: 54%;
            margin-left: auto;
        }

        .status-box-table th,
        .status-box-table td {
            border: 1px solid #000000;
            text-align: center;
            width: 33.33%;
        }

        .status-box-table th {
            font-size: {{ $paper === 'F4' ? '8pt' : '7.5pt' }};
            font-weight: bold;
            padding: 2.5px 4px;
            background-color: #f5f5f5;
        }

        .status-box-table td {
            font-size: {{ $paper === 'F4' ? '8pt' : '7.5pt' }};
            height: {{ $paper === 'F4' ? '28px' : '22px' }};
            padding: 2px 4px;
            vertical-align: middle;
        }

        /* Tabel Keuangan */
        .finance-table {
            margin-bottom: {{ $paper === 'F4' ? '8px' : '6px' }};
        }

        .finance-table th,
        .finance-table td {
            border: 1px solid #000000;
            padding: {{ $paper === 'F4' ? '3.5px 4px' : '2.5px 3.5px' }};
            vertical-align: middle;
        }

        .finance-table th {
            font-size: {{ $paper === 'F4' ? '7.8pt' : '7.2pt' }};
            font-weight: bold;
            text-align: center;
            background-color: #f5f5f5;
            line-height: 1.15;
        }

        .finance-table td {
            font-size: {{ $paper === 'F4' ? '8pt' : '7.3pt' }};
            height: {{ $paper === 'F4' ? '38px' : '30px' }};
            vertical-align: top;
        }

        .num-cell {
            text-align: right;
            white-space: nowrap;
        }

        .num-bold {
            font-weight: bold;
        }

        /* Tabel Pejabat Pemeriksa */
        .pejabat-table th,
        .pejabat-table td {
            border: 1px solid #000000;
            padding: {{ $paper === 'F4' ? '4px 5px' : '3px 4px' }};
        }

        .pejabat-table th {
            font-size: {{ $paper === 'F4' ? '8pt' : '7.5pt' }};
            font-weight: bold;
            text-align: center;
            background-color: #f5f5f5;
            vertical-align: middle;
        }

        .pejabat-table td {
            font-size: {{ $paper === 'F4' ? '8pt' : '7.4pt' }};
            vertical-align: top;
            line-height: 1.25;
        }

        .s1-pejabat-row td {
            height: {{ $paper === 'F4' ? '58px' : '44px' }};
        }

        /* =============================================================== */
        /* SURAT 2 STYLES (26 baris + footer notes — ketat 1 halaman)      */
        /* =============================================================== */
        .s2-title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 {{ $paper === 'F4' ? '6px' : '4px' }} 0;
            font-size: {{ $paper === 'F4' ? '10.5pt' : '9.5pt' }};
            letter-spacing: 0.3px;
        }

        .s2-ceklis-table {
            margin-bottom: {{ $paper === 'F4' ? '6px' : '4px' }};
        }

        .s2-ceklis-table th,
        .s2-ceklis-table td {
            font-size: {{ $paper === 'F4' ? '8pt' : '7.2pt' }};
            line-height: 1.1;
            vertical-align: middle;
        }

        .s2-ceklis-table th.s2-box-head {
            border: 1px solid #000000;
            text-align: center;
            font-weight: bold;
            padding: {{ $paper === 'F4' ? '2.5px 2px' : '1.5px 2px' }};
            background-color: #f5f5f5;
            width: 7%;
        }

        .s2-ceklis-table td.s2-no {
            width: 5%;
            text-align: right;
            padding: {{ $paper === 'F4' ? '2px 5px 2px 2px' : '1.2px 4px 1.2px 2px' }};
        }

        .s2-ceklis-table td.s2-label {
            width: 69%;
            padding: {{ $paper === 'F4' ? '2px 4px' : '1.2px 3px' }};
        }

        .s2-ceklis-table td.s2-no-right {
            width: 5%;
            text-align: right;
            padding: {{ $paper === 'F4' ? '2px 5px 2px 2px' : '1.2px 4px 1.2px 2px' }};
        }

        .s2-ceklis-table td.s2-box-cell {
            border: 1px solid #000000;
            text-align: center;
            width: 7%;
            padding: {{ $paper === 'F4' ? '1.5px 2px' : '0.8px 2px' }};
            font-size: {{ $paper === 'F4' ? '8.5pt' : '7.8pt' }};
        }

        .s2-status-table {
            width: 54%;
            margin-left: auto;
            margin-bottom: {{ $paper === 'F4' ? '6px' : '4px' }};
        }

        .s2-status-table th,
        .s2-status-table td {
            border: 1px solid #000000;
            text-align: center;
            width: 33.33%;
        }

        .s2-status-table th {
            font-size: {{ $paper === 'F4' ? '7.8pt' : '7pt' }};
            font-weight: bold;
            padding: {{ $paper === 'F4' ? '2px 4px' : '1.5px 3px' }};
            background-color: #f5f5f5;
        }

        .s2-status-table td {
            font-size: {{ $paper === 'F4' ? '7.8pt' : '7pt' }};
            height: {{ $paper === 'F4' ? '24px' : '18px' }};
            padding: 1.5px 3px;
            vertical-align: middle;
        }

        .s2-finance-table {
            margin-bottom: {{ $paper === 'F4' ? '6px' : '4px' }};
        }

        .s2-finance-table th,
        .s2-finance-table td {
            border: 1px solid #000000;
            padding: {{ $paper === 'F4' ? '3px 3.5px' : '2px 3px' }};
        }

        .s2-finance-table th {
            font-size: {{ $paper === 'F4' ? '7.5pt' : '6.8pt' }};
            font-weight: bold;
            text-align: center;
            background-color: #f5f5f5;
            vertical-align: middle;
            line-height: 1.1;
        }

        .s2-finance-table td {
            font-size: {{ $paper === 'F4' ? '7.6pt' : '6.9pt' }};
            height: {{ $paper === 'F4' ? '32px' : '24px' }};
            vertical-align: top;
        }

        .s2-pejabat-table {
            margin-bottom: {{ $paper === 'F4' ? '6px' : '4px' }};
        }

        .s2-pejabat-table th,
        .s2-pejabat-table td {
            border: 1px solid #000000;
            padding: {{ $paper === 'F4' ? '3px 5px' : '2px 4px' }};
        }

        .s2-pejabat-table th {
            font-size: {{ $paper === 'F4' ? '7.8pt' : '7pt' }};
            font-weight: bold;
            text-align: center;
            background-color: #f5f5f5;
            vertical-align: middle;
        }

        .s2-pejabat-table td {
            font-size: {{ $paper === 'F4' ? '7.8pt' : '7pt' }};
            vertical-align: top;
            height: {{ $paper === 'F4' ? '44px' : '32px' }};
            line-height: 1.2;
        }

        .s2-footer {
            font-size: {{ $paper === 'F4' ? '7.5pt' : '6.8pt' }};
            line-height: 1.25;
            margin-top: {{ $paper === 'F4' ? '4px' : '2px' }};
        }

        .s2-footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .s2-footer-table td {
            padding: 0.8px 0;
            vertical-align: top;
        }

        .s2-bpjs-note {
            margin-top: {{ $paper === 'F4' ? '4px' : '2px' }};
            font-weight: bold;
        }
    </style>
</head>
<body>
    @if ($dataSurat1 !== null)
        <div class="{{ $dataSurat2 !== null ? 'page-break' : '' }}">
            @include('spm.pdf._surat_1', ['data' => $dataSurat1])
        </div>
    @endif

    @if ($dataSurat2 !== null)
        <div>
            @include('spm.pdf._surat_2', ['data' => $dataSurat2])
        </div>
    @endif
</body>
</html>
