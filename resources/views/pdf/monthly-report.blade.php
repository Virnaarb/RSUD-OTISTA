<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan Keluhan - {{ $periodLabel }}</title>
    <style>
        @page { margin: 20px; size: A4; }
        body { font-family: Arial, sans-serif; font-size: 10px; line-height: 1.4; margin: 0; padding: 0; }
        .header { background: #1e3a5f; color: white; padding: 20px 30px; text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 16px; margin: 0 0 4px 0; }
        .header h2 { font-size: 13px; margin: 0 0 4px 0; }
        .header p { font-size: 11px; margin: 0; color: #cdd6f4; }
        .stats-row { display: table; width: 100%; margin: 15px 0; }
        .stat-box { display: table-cell; text-align: center; padding: 10px; background: #f8f9fa; border: 1px solid #e5e7eb; width: 16%; }
        .stat-number { font-size: 22px; font-weight: bold; color: #1e3a5f; }
        .stat-label { font-size: 9px; color: #666; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; font-size: 9px; }
        table th, table td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; vertical-align: top; }
        table th { background: #1e3a5f; color: white; font-weight: bold; }
        tr:nth-child(even) { background: #f9fafb; }
        .badge { padding: 2px 6px; border-radius: 10px; font-size: 8px; font-weight: bold; white-space: nowrap; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-in_progress { background: #dbeafe; color: #1e40af; }
        .badge-resolved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .section-title { font-size: 12px; font-weight: bold; color: #1e3a5f; margin: 20px 0 8px 0; border-bottom: 2px solid #1e3a5f; padding-bottom: 4px; }
        .footer { text-align: center; margin-top: 25px; padding: 15px; background: #f8f9fa; font-size: 9px; color: #666; border-top: 1px solid #ddd; }
        .response-box { background: #f0fdf4; border-left: 3px solid #16a34a; padding: 6px 10px; margin: 4px 0; font-size: 8px; }
        .kop { display: table; width: 100%; margin-bottom: 10px; border-bottom: 2px solid #1e3a5f; padding-bottom: 10px; }
        .kop-logo { display: table-cell; width: 60px; vertical-align: middle; text-align: center; }
        .kop-text { display: table-cell; vertical-align: middle; padding-left: 12px; }
    </style>
</head>
<body>

<!-- KOP SURAT -->
<div class="kop">
    <div class="kop-logo">
        @if(!empty($logoKab))
        <img src="{{ $logoKab }}" style="width:50px; height:50px; object-fit:contain;">
        @endif
    </div>
    <div class="kop-text">
        <div style="font-size:9px; color:#555;">PEMERINTAH KABUPATEN BANDUNG</div>
        <div style="font-size:14px; font-weight:bold; color:#1e3a5f;">RUMAH SAKIT UMUM DAERAH OTO ISKANDAR DI NATA</div>
        <div style="font-size:9px; color:#555;">Jl. Raya Soreang KM 17 Soreang, Kab. Bandung 40912</div>
    </div>
    <div style="display:table-cell; width:60px; vertical-align:middle; text-align:right;">
        @if(!empty($logoRsud))
        <img src="{{ $logoRsud }}" style="width:50px; height:50px; object-fit:contain;">
        @endif
    </div>
</div>

<div style="text-align:center; margin-bottom:15px;">
    <div style="font-size:13px; font-weight:bold; text-transform:uppercase; color:#1e3a5f;">
        LAPORAN BULANAN PENGADUAN / KELUHAN
    </div>
    <div style="font-size:11px; color:#555; margin-top:3px;">Periode: {{ $periodLabel }}</div>
    @if(!empty($sourceLabel))
    <div style="font-size:10px; color:#555; margin-top:3px;">Sumber keluhan: {{ $sourceLabel }}</div>
    @endif
</div>

<!-- STATISTIK -->
<div class="section-title">Ringkasan Statistik</div>
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-number">{{ $statistics['total'] }}</div>
        <div class="stat-label">Total Masuk</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color:#2563eb;">{{ $statistics['answered'] }}</div>
        <div class="stat-label">Sudah Dijawab</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color:#d97706;">{{ $statistics['pending'] }}</div>
        <div class="stat-label">Menunggu</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color:#3b82f6;">{{ $statistics['in_progress'] }}</div>
        <div class="stat-label">Diproses</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color:#16a34a;">{{ $statistics['resolved'] }}</div>
        <div class="stat-label">Selesai</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color:#dc2626;">{{ $statistics['rejected'] }}</div>
        <div class="stat-label">Ditolak</div>
    </div>
</div>

<!-- REKAP PER JENIS -->
@if(!empty($statistics['by_type']) && $statistics['by_type']->count())
<div class="section-title">Rekap per Jenis Keluhan</div>
<table>
    <thead><tr><th>Jenis</th><th>Jumlah</th><th>Persentase</th></tr></thead>
    <tbody>
        @foreach($statistics['by_type'] as $type => $count)
        <tr>
            <td>{{ ucfirst($type) }}</td>
            <td>{{ $count }}</td>
            <td>{{ $statistics['total'] > 0 ? round(($count / $statistics['total']) * 100, 1) : 0 }}%</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<!-- DAFTAR KELUHAN YANG SUDAH DIJAWAB -->
<div class="section-title">Daftar Keluhan yang Sudah Ditindaklanjuti ({{ $complaints->count() }} keluhan)</div>

@if($complaints->isEmpty())
<p style="text-align:center; color:#999; padding:15px;">
    Tidak ada keluhan yang sudah dijawab pada periode {{ $periodLabel }}
    @if(!empty($sourceLabel)) dengan sumber {{ $sourceLabel }} @endif.
</p>
@else
<table>
    <thead>
        <tr>
            <th style="width:20px;">No</th>
            <th style="width:85px;">No. Tiket</th>
            <th style="width:55px;">Tgl Masuk</th>
            <th style="width:70px;">Sumber</th>
            <th style="width:80px;">Pelapor</th>
            <th>Keluhan</th>
            <th style="width:90px;">Ditugaskan ke</th>
            <th style="width:55px;">Status</th>
            <th>Tindak Lanjut Terakhir</th>
        </tr>
    </thead>
    <tbody>
        @foreach($complaints as $i => $complaint)
        @php $lastResp = $complaint->responses->last(); @endphp
        <tr>
            <td>{{ $i + 1 }}</td>
            <td style="font-family:monospace; font-size:8px;">{{ $complaint->complaint_number }}</td>
            <td>{{ $complaint->created_at->format('d/m/Y') }}</td>
            <td>{{ implode(', ', $complaint->source_labels) ?: 'Tidak diketahui' }}</td>
            <td>{{ \Str::limit($complaint->reporter_name, 18) }}</td>
            <td>{{ \Str::limit($complaint->complaint_description, 60) }}</td>
            <td>{{ \Str::limit($complaint->assignedToDepartment->name ?? '-', 22) }}</td>
            <td>
                <span class="badge badge-{{ $complaint->status }}">
                    {{ match($complaint->status) { 'pending'=>'Menunggu', 'in_progress'=>'Diproses', 'resolved'=>'Selesai', 'rejected'=>'Ditolak', default=>$complaint->status } }}
                </span>
            </td>
            <td>
                @if($lastResp)
                <div style="font-size:8px;">
                    <strong>{{ $lastResp->user->name ?? '-' }}</strong> — {{ $lastResp->created_at->format('d/m/Y') }}<br>
                    @if($lastResp->followup_action)
                    {{ \Str::limit($lastResp->followup_action, 60) }}
                    @endif
                </div>
                @else
                <span style="color:#999;">-</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<div class="footer">
    <p><strong>Digenerate otomatis pada {{ now()->format('d F Y H:i') }}</strong></p>
    <p>&copy; {{ date('Y') }} RSUD OTO ISKANDAR DI NATA — Sistem SIPEKA</p>
</div>

</body>
</html>
