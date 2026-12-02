<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Departemen {{ $department->name }} - {{ $periodLabel }}</title>
    <style>
        @page { margin: 20px; size: A4; }
        body { font-family: Arial, sans-serif; font-size: 10px; line-height: 1.4; margin: 0; padding: 0; }
        .kop { display: table; width: 100%; margin-bottom: 10px; border-bottom: 2px solid #1e3a5f; padding-bottom: 10px; }
        .kop-logo { display: table-cell; width: 60px; vertical-align: middle; text-align: center; }
        .kop-text { display: table-cell; vertical-align: middle; padding-left: 12px; }
        .stats-row { display: table; width: 100%; margin: 12px 0; }
        .stat-box { display: table-cell; text-align: center; padding: 10px 6px; background: #f8f9fa; border: 1px solid #e5e7eb; }
        .stat-number { font-size: 20px; font-weight: bold; color: #1e3a5f; }
        .stat-label { font-size: 8px; color: #666; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 9px; }
        table th, table td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; vertical-align: top; }
        table th { background: #1e3a5f; color: white; font-weight: bold; }
        tr:nth-child(even) { background: #f9fafb; }
        .badge { padding: 2px 6px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-in_progress { background: #dbeafe; color: #1e40af; }
        .badge-resolved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .badge-belum { background: #fee2e2; color: #991b1b; }
        .badge-proses { background: #fef3c7; color: #92400e; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .section-title { font-size: 11px; font-weight: bold; color: #1e3a5f; margin: 18px 0 6px 0; border-bottom: 2px solid #1e3a5f; padding-bottom: 3px; }
        .complaint-block { margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; overflow: hidden; }
        .complaint-header { background: #f1f5f9; padding: 6px 10px; border-bottom: 1px solid #ddd; }
        .complaint-body { padding: 6px 10px; }
        .response-item { background: #f0fdf4; border-left: 3px solid #16a34a; padding: 6px 10px; margin: 6px 0; font-size: 8px; }
        .no-response { background: #fff7ed; border-left: 3px solid #f97316; padding: 6px 10px; margin: 6px 0; font-size: 8px; color: #9a3412; }
        .footer { text-align: center; margin-top: 20px; padding: 12px; background: #f8f9fa; font-size: 9px; color: #666; border-top: 1px solid #ddd; }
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
        LAPORAN PENGADUAN — {{ strtoupper($department->name) }}
    </div>
    <div style="font-size:10px; color:#555; margin-top:3px;">Periode: {{ $periodLabel }}</div>
    @if($department->head_name)
    <div style="font-size:9px; color:#777; margin-top:2px;">Kepala: {{ $department->head_name }} {{ $department->head_title }}</div>
    @endif
</div>

<!-- STATISTIK -->
<div class="section-title">Ringkasan Statistik</div>
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-number">{{ $statistics['total'] }}</div>
        <div class="stat-label">Total Diterima</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color:#2563eb;">{{ $statistics['answered'] }}</div>
        <div class="stat-label">Sudah Direspons</div>
    </div>
    <div class="stat-box">
        <div class="stat-number" style="color:#f97316;">{{ $statistics['total'] - $statistics['answered'] }}</div>
        <div class="stat-label">Belum Direspons</div>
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

<!-- DETAIL KELUHAN + RESPONS LENGKAP -->
<div class="section-title">Detail Keluhan dan Tindak Lanjut ({{ $complaints->count() }} keluhan)</div>

@if($complaints->isEmpty())
<p style="text-align:center; color:#999; padding:15px;">Tidak ada keluhan untuk departemen ini pada periode {{ $periodLabel }}.</p>
@else
@foreach($complaints as $i => $complaint)
<div class="complaint-block">
    <div class="complaint-header">
        <span style="font-weight:bold; color:#1e3a5f; font-family:monospace; font-size:9px;">{{ $complaint->complaint_number }}</span>
        &nbsp;|&nbsp;
        <span style="font-weight:bold;">{{ \Str::limit($complaint->reporter_name, 25) }}</span>
        &nbsp;|&nbsp;
        <span style="color:#555;">{{ $complaint->created_at->format('d/m/Y') }}</span>
        &nbsp;|&nbsp;
        {{ ucfirst($complaint->complaint_type) }}
        &nbsp;&nbsp;
        <span class="badge badge-{{ $complaint->status }}">
            {{ match($complaint->status) { 'pending'=>'Menunggu', 'in_progress'=>'Diproses', 'resolved'=>'Selesai', 'rejected'=>'Ditolak', default=>$complaint->status } }}
        </span>
        @if($complaint->complaint_location)
        &nbsp;|&nbsp; <span style="color:#666; font-size:8px;">{{ \Str::limit($complaint->complaint_location, 25) }}</span>
        @endif
    </div>
    <div class="complaint-body">
        <div style="margin-bottom:6px;">
            <strong>Keluhan:</strong> {{ \Str::limit($complaint->complaint_description, 150) }}
        </div>
        @if($complaint->responses->count() > 0)
        <div style="font-size:8px; font-weight:bold; color:#15803d; margin-bottom:3px;">
            Tindak Lanjut ({{ $complaint->responses->count() }} respons):
        </div>
        @foreach($complaint->responses as $response)
        <div class="response-item">
            <strong>{{ $response->user->name ?? '-' }}</strong>
            ({{ $response->user->department->name ?? '-' }}) —
            {{ $response->created_at->format('d/m/Y H:i') }}
            @if($response->followup_status)
            &nbsp;
            <span class="badge badge-{{ $response->followup_status }}">
                {{ match($response->followup_status) { 'belum'=>'Belum', 'proses'=>'Diproses', 'selesai'=>'Selesai', default=>$response->followup_status } }}
            </span>
            @endif
            @if($response->followup_action)
            <br><strong>Tindak Lanjut:</strong> {{ \Str::limit($response->followup_action, 100) }}
            @endif
            @if($response->followup_result)
            <br><strong>Hasil:</strong> {{ \Str::limit($response->followup_result, 100) }}
            @endif
            @if($response->followup_by)
            <br><strong>Oleh:</strong> {{ $response->followup_by }}
            @if($response->followup_date)
            &nbsp;|&nbsp; {{ $response->followup_date->format('d/m/Y') }}
            @endif
            @endif
        </div>
        @endforeach
        @else
        <div class="no-response">
            Belum ada tindak lanjut dari unit ini
        </div>
        @endif
    </div>
</div>
@endforeach
@endif

<div class="footer">
    <p><strong>Digenerate otomatis pada {{ now()->format('d F Y H:i') }}</strong></p>
    <p>&copy; {{ date('Y') }} RSUD OTO ISKANDAR DI NATA — Sistem SIPEKA | {{ $department->name }}</p>
</div>

</body>
</html>
