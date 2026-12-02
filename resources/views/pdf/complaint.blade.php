<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Formulir Pengaduan - {{ $complaint->complaint_number }}</title>
    <style>
        @page {
            margin-top: 16mm;
            margin-bottom: 14mm;
            margin-left: 30mm;   /* 3 cm kiri */
            margin-right: 40mm;  /* 4 cm kanan */
            size: A4 portrait;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            line-height: 1.4;
            color: #000;
        }

        /* ══ KOP ══ */
        .kop {
            border: 1px solid #888;
            margin-bottom: 0;
        }

        /* ══ TANGGAL ══ */
        .row-tanggal {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            border-top: none;
        }
        .row-tanggal td {
            padding: 3px 7px;
            font-size: 9px;
            font-weight: bold;
        }
        .row-tanggal .kiri { border-right: 1px solid #000; width: 50%; }
        .row-tanggal .val  { font-weight: normal; color: #cc0000; text-decoration: underline; }

        /* ══ INTRO ══ */
        .intro {
            border: 1px solid #000;
            border-top: none;
            padding: 5px 7px;
            font-size: 8.5px;
            line-height: 1.55;
        }

        /* ══ DATA PELANGGAN ══ */
        .label-section {
            font-weight: bold;
            font-size: 9px;
            margin: 7px 0 3px 0;
        }
        .tbl-data {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        .tbl-data td { padding: 1.5px 0; vertical-align: top; }
        .tbl-data .l { width: 115px; }
        .tbl-data .s { width: 8px; }
        .tbl-data .v { border-bottom: 0.5px solid #888; padding-bottom: 1px; }

        /* ══ DESKRIPSI ══ */
        .deskripsi-title {
            font-weight: bold;
            font-size: 9px;
            margin: 8px 0 3px 0;
        }
        .deskripsi-box {
            border: 1px solid #000;
            min-height: 170px;
            padding: 6px 8px;
            font-size: 9px;
            line-height: 1.6;
        }
        .deskripsi-item { margin: 2px 0; }

        /* ══ INFO EXTRA ══ */
        .info-extra {
            font-size: 8.5px;
            margin-top: 4px;
            padding: 2px 0;
            border-top: 0.5px solid #ccc;
        }

        /* ══ TTD ══ */
        .tbl-ttd {
            width: 100%;
            border-collapse: collapse;
            border: 1px dashed #888;
            margin-top: 14px;
        }
        .tbl-ttd td {
            width: 50%;
            text-align: center;
            padding: 8px 10px 16px;
            border: 1px dashed #888;
            font-size: 9px;
            font-weight: bold;
            vertical-align: top;
        }
        .sign-line {
            display: inline-block;
            min-width: 120px;
            border-top: 1px solid #000;
            margin-top: 32px;
            padding-top: 2px;
            font-size: 9px;
            font-weight: normal;
        }

        /* ══ NO LAPORAN ══ */
        .no-lap {
            text-align: right;
            margin-top: 8px;
        }
        .no-lap span {
            display: inline-block;
            border: 1px solid #000;
            padding: 2px 10px;
            font-size: 9px;
        }
    </style>
</head>
<body>

@php
    $petugasMatrix   = $complaint->petugas_matrix   ?? [];
    $fasilitasMatrix = $complaint->fasilitas_matrix ?? [];
    $sistemMasalah   = $complaint->sistem_masalah   ?? [];
    $laporanVia      = $complaint->laporan_via      ?? [];

    // Petugas lines
    $petugasLines = [];
    foreach ($petugasMatrix as $p => $m) {
        $m = array_filter((array)$m);
        if ($m) $petugasLines[] = $p . ': ' . implode(', ', $m);
    }
    // Fasilitas lines
    $fasilitasLines = [];
    foreach ($fasilitasMatrix as $f => $m) {
        $m = array_filter((array)$m);
        if ($m) $fasilitasLines[] = $f . ': ' . implode(', ', $m);
    }
    // Sistem
    $sistemClean = array_filter($sistemMasalah, fn($s) => $s !== '__lainnya__');
@endphp

{{-- KOP --}}
<div class="kop">
    @include('pdf.partials.kop')
</div>

{{-- TANGGAL --}}
<table class="row-tanggal">
    <tr>
        <td class="kiri">
            TANGGAL PELAPORAN :
            <span class="val">&nbsp;&nbsp;{{ $complaint->created_at->format('d / m / Y') }}&nbsp;&nbsp;</span>
        </td>
        <td>
            TANGGAL KEJADIAN :
            <span class="val">&nbsp;&nbsp;{{ $complaint->incident_date ? $complaint->incident_date->format('d / m / Y') : '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' }}&nbsp;&nbsp;</span>
        </td>
    </tr>
</table>

{{-- INTRO --}}
<div class="intro">
    Pelanggan RSUD Oto Iskandar Di Nata yang kami hormati,<br>
    Setiap KELUHAN/SARAN/MASUKAN yang Anda sampaikan sangatlah bermanfaat sebagai masukan bagi kami untuk meningkatkan
    pelayanan kesehatan di Rumah Sakit. Oleh karena itu, mohon ketersediaan Bapak/Ibu/Saudara agar dapat mencurahkan
    aspirasi Anda pada formulir yang telah tersedia. Atas perhatiannya, kami ucapkan terima kasih.
</div>

{{-- DATA PELANGGAN --}}
<div class="label-section">DATA PELANGGAN</div>
<table class="tbl-data">
    <tr>
        <td class="l">Nama Pembuat</td><td class="s">:</td>
        <td class="v">{{ $complaint->reporter_name }}</td>
    </tr>
    <tr>
        <td class="l">Nama Pasien</td><td class="s">:</td>
        <td class="v">{{ $complaint->patient_name ?? '-' }}</td>
    </tr>
    <tr>
        <td class="l">Tanggal Lahir Pasien</td><td class="s">:</td>
        <td class="v">{{ $complaint->reporter_birth_date ? $complaint->reporter_birth_date->format('d / m / Y') : '-' }}</td>
    </tr>
    <tr>
        <td class="l">Nomor Rekam Medis</td><td class="s">:</td>
        <td class="v">{{ $complaint->patient_medical_record ?? '-' }}</td>
    </tr>
    <tr>
        <td class="l">Alamat</td><td class="s">:</td>
        <td class="v">{{ $complaint->reporter_address ?? '-' }}</td>
    </tr>
    <tr>
        <td class="l">Kontak yang dapat dihubungi</td><td class="s">:</td>
        <td class="v">{{ $complaint->reporter_phone ?? $complaint->reporter_username ?? '-' }}</td>
    </tr>
</table>

{{-- DESKRIPSI --}}
<div class="deskripsi-title">DESKRIPSI KELUHAN/SARAN/MASUKAN</div>
<div class="deskripsi-box">
    <div class="deskripsi-item">{{ $complaint->complaint_description }}</div>

    @if(count($petugasLines) > 0)
    <br>
    <div class="deskripsi-item"><strong>Bagian Petugas:</strong></div>
    @foreach($petugasLines as $line)
    <div class="deskripsi-item">&nbsp;&nbsp;• {{ $line }}</div>
    @endforeach
    @endif

    @if(count($fasilitasLines) > 0)
    <br>
    <div class="deskripsi-item"><strong>Bagian Fasilitas:</strong></div>
    @foreach($fasilitasLines as $line)
    <div class="deskripsi-item">&nbsp;&nbsp;• {{ $line }}</div>
    @endforeach
    @endif

    @if(count($sistemClean) > 0 || $complaint->sistem_masalah_lainnya)
    <br>
    <div class="deskripsi-item"><strong>Permasalahan Sistem &amp; Lainnya:</strong></div>
    @foreach($sistemClean as $s)
    <div class="deskripsi-item">&nbsp;&nbsp;• {{ $s }}</div>
    @endforeach
    @if($complaint->sistem_masalah_lainnya)
    <div class="deskripsi-item">&nbsp;&nbsp;• {{ $complaint->sistem_masalah_lainnya }}</div>
    @endif
    @endif
</div>

{{-- INFO TAMBAHAN --}}
<div class="info-extra">
    <strong>Lokasi:</strong> {{ $complaint->complaint_location ?? 'Tidak Spesifik' }}
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <strong>Jenis:</strong> {{ ucfirst($complaint->complaint_type ?? '-') }}
    &nbsp;&nbsp;|&nbsp;&nbsp;
    <strong>Via:</strong>
    @php
        $sourceOptions = \App\Models\Complaint::sourceOptions();
        $viaLabels = [];
        if ($laporanVia && count($laporanVia)) {
            foreach ($laporanVia as $v) {
                $viaLabels[] = $sourceOptions[$v] ?? $v;
            }
        }
    @endphp
    @if(count($viaLabels)){{ implode(', ', $viaLabels) }}@else{{ $complaint->source_label }}@endif
</div>

{{-- TANDA TANGAN --}}
<table class="tbl-ttd">
    <tr>
        <td>
            PELAPOR :<br>
            <span class="sign-line">{{ $complaint->reporter_name }}</span>
        </td>
        <td>
            PETUGAS YANG MENERIMA :<br>
            <span class="sign-line">{{ $complaint->creator->name ?? '' }}</span>
        </td>
    </tr>
</table>

{{-- NO LAPORAN --}}
<div class="no-lap">
    <span>No. Laporan : {{ $complaint->complaint_number }}</span>
</div>

</body>
</html>
