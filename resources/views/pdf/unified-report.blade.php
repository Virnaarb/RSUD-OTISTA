<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keluhan SIPEKA</title>
    <style>
        @page { margin: 20px; size: A4 landscape; }
        body { font-family: Arial, sans-serif; font-size: 9px; line-height: 1.4; margin: 0; padding: 0; color: #222; }
        .kop { display: table; width: 100%; margin-bottom: 10px; border-bottom: 2px solid #1e3a5f; padding-bottom: 10px; }
        .kop-logo { display: table-cell; width: 55px; vertical-align: middle; text-align: center; }
        .kop-text { display: table-cell; vertical-align: middle; padding-left: 12px; }
        .kop-logo-right { display: table-cell; width: 55px; vertical-align: middle; text-align: right; }
        h1 { font-size: 13px; font-weight: bold; text-align: center; text-transform: uppercase; color: #1e3a5f; margin: 10px 0 4px 0; }
        .subtitle { font-size: 10px; text-align: center; color: #555; margin-bottom: 14px; }
        .filter-info { background: #f0f4ff; border: 1px solid #c7d2fe; padding: 6px 10px; margin-bottom: 12px; font-size: 8px; }
        .filter-info span { margin-right: 15px; }
        .stats-row { display: table; width: 100%; margin: 10px 0 14px 0; }
        .stat-box { display: table-cell; text-align: center; padding: 8px 4px; background: #f8f9fa; border: 1px solid #e5e7eb; }
        .stat-number { font-size: 18px; font-weight: bold; color: #1e3a5f; }
        .stat-label { font-size: 8px; color: #666; margin-top: 2px; }
        .section-title { font-size: 11px; font-weight: bold; color: #1e3a5f; margin: 14px 0 6px 0; border-bottom: 1px solid #1e3a5f; padding-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 8px; }
        table th { background: #1e3a5f; color: white; padding: 5px 6px; text-align: left; font-weight: bold; }
        table td { border-bottom: 1px solid #e5e7eb; padding: 5px 6px; vertical-align: top; }
        tr:nth-child(even) td { background: #f9fafb; }
        .badge { padding: 2px 5px; border-radius: 8px; font-size: 7px; font-weight: bold; white-space: nowrap; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-in_progress { background: #dbeafe; color: #1e40af; }
        .badge-resolved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .footer { text-align: center; margin-top: 20px; padding: 10px; border-top: 1px solid #ddd; font-size: 8px; color: #666; }
        .pct-bar { background: #e5e7eb; border-radius: 4px; height: 6px; width: 100%; margin-top: 3px; }
        .pct-fill { background: #2563eb; border-radius: 4px; height: 6px; }
    </style>
</head>
<body>

{{-- KOP SURAT --}}
<div class="kop">
    <div class="kop-logo">
        @if(!empty($logoKab))
        <img src="{{ $logoKab }}" style="width:48px; height:48px; object-fit:contain;">
        @endif
    </div>
    <div class="kop-text">
        <div style="font-size:8px; color:#555;">PEMERINTAH KABUPATEN BANDUNG</div>
        <div style="font-size:13px; font-weight:bold; color:#1e3a5f;">RUMAH SAKIT UMUM DAERAH OTO ISKANDAR DI NATA</div>
        <div style="font-size:8px; color:#555;">Jl. Raya Soreang KM 17 Soreang, Kab. Bandung 40912</div>
    </div>
    <div class="kop-logo-right">
        @if(!empty($logoRsud))
        <img src="{{ $logoRsud }}" style="width:48px; height:48px; object-fit:contain;">
        @endif
    </div>
</div>

{{-- JUDUL --}}
<h1>LAPORAN KELUHAN MASYARAKAT</h1>

{{-- INFO FILTER AKTIF --}}
@php
    $filterLabels = [];
    if (!empty($filters['date_from']) || !empty($filters['date_to'])) {
        $filterLabels[] = 'Periode: ' . ($filters['date_from'] ?? '...') . ' s/d ' . ($filters['date_to'] ?? '...');
    }
    if (!empty($filters['year'])) {
        $filterLabels[] = 'Tahun: ' . $filters['year'];
    }
    if (!empty($filters['source'])) {
        $filterLabels[] = 'Sumber: ' . ($sourceOptions[$filters['source']] ?? $filters['source']);
    }
    if (!empty($filters['status'])) {
        $statusMap = ['pending'=>'Menunggu','in_progress'=>'Diproses','resolved'=>'Selesai','rejected'=>'Ditolak'];
        $filterLabels[] = 'Status: ' . ($statusMap[$filters['status']] ?? $filters['status']);
    }
    if (!empty($filters['complaint_type'])) {
        $filterLabels[] = 'Kategori: ' . ucfirst($filters['complaint_type']);
    }
@endphp

<div class="subtitle">
    {{ empty($filterLabels) ? 'Semua Data' : implode(' | ', $filterLabels) }}
</div>

{{-- STATISTIK --}}
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-number">{{ $statistics['total'] }}</div>
        <div class="stat-label">Total</div>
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
    <div class="stat-box">
        <div class="stat-number" style="color:#0891b2;">{{ $statistics['completion_pct'] }}%</div>
        <div class="stat-label">Terselesaikan</div>
    </div>
</div>

{{-- TABEL KELUHAN --}}
<div class="section-title">Daftar Keluhan ({{ $complaints->count() }} data)</div>

@if($complaints->isEmpty())
<p style="text-align:center; color:#999; padding:15px;">Tidak ada data keluhan yang sesuai dengan filter yang dipilih.</p>
@else
<table>
    <thead>
        <tr>
            <th style="width:22px;">No</th>
            <th style="width:90px;">Nomor Keluhan</th>
            <th style="width:55px;">Tanggal</th>
            <th style="width:75px;">Nama Pelapor</th>
            <th style="width:65px;">Sumber</th>
            <th style="width:60px;">Kategori</th>
            <th>Deskripsi Keluhan</th>
            <th style="width:90px;">Bidang Tujuan</th>
            <th style="width:55px;">Status</th>
            <th style="width:45px;">Prioritas</th>
        </tr>
    </thead>
    <tbody>
        @foreach($complaints as $i => $complaint)
        <tr>
            <td style="text-align:center;">{{ $i + 1 }}</td>
            <td style="font-family:monospace; font-size:7.5px;">{{ $complaint->complaint_number }}</td>
            <td>{{ $complaint->created_at->format('d/m/Y') }}</td>
            <td>{{ \Str::limit($complaint->reporter_name, 18) }}</td>
            <td>{{ \Str::limit($complaint->source_label, 15) }}</td>
            <td>{{ \Str::limit(ucfirst($complaint->complaint_type ?? '-'), 15) }}</td>
            <td>{{ \Str::limit($complaint->complaint_description, 70) }}</td>
            <td>{{ \Str::limit($complaint->assignedToDepartment->name ?? 'Belum Diteruskan', 22) }}</td>
            <td>
                <span class="badge badge-{{ $complaint->status }}">
                    {{ match($complaint->status) {
                        'pending'     => 'Menunggu',
                        'in_progress' => 'Diproses',
                        'resolved'    => 'Selesai',
                        'rejected'    => 'Ditolak',
                        default       => $complaint->status
                    } }}
                </span>
            </td>
            <td>
                {{ match($complaint->priority) {
                    'urgent' => 'Mendesak',
                    'high'   => 'Tinggi',
                    'medium' => 'Sedang',
                    'low'    => 'Rendah',
                    default  => $complaint->priority ?? '-'
                } }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- FOOTER --}}
<div class="footer">
    <strong>Dicetak otomatis oleh SIPEKA &mdash; RSUD Oto Iskandar Dinata</strong> &nbsp;&bull;&nbsp;
    {{ now()->format('d F Y H:i') }}
</div>

</body>
</html>
