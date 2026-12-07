<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekapitulasi Dashboard SIPEKA - Periode {{ $period }}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm 20mm 20mm 20mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 9.5px; line-height: 1.4; color: #222; margin: 0; }

        .doc-footer {
            position: fixed; bottom: -12mm; left: 0; right: 0; height: 8mm;
            border-top: 1px solid #ccc; padding-top: 4px;
            font-size: 7.5px; color: #777;
        }
        .doc-footer .pagenum:before { content: counter(page); }

        h1 { font-size: 13px; text-align: center; text-transform: uppercase; color: #1e3a5f; margin: 12px 0 2px; letter-spacing: .3px; }
        .subtitle { text-align: center; font-size: 9.5px; color: #555; margin-bottom: 2px; }
        .printed { text-align: center; font-size: 8px; color: #888; margin-bottom: 12px; }

        .section-title {
            font-size: 10.5px; font-weight: bold; color: #1e3a5f;
            border-bottom: 1.5px solid #1e3a5f; padding-bottom: 3px; margin: 14px 0 6px;
        }

        /* Kartu statistik */
        .stats { width: 100%; border-collapse: separate; border-spacing: 5px 0; margin: 0 -5px; }
        .stats td { width: 25%; border: 1px solid #d1d5db; border-top: 3px solid #2563eb; text-align: center; padding: 8px 4px; }
        .stats .num { font-size: 20px; font-weight: bold; }
        .stats .lbl { font-size: 8.5px; color: #555; margin-top: 2px; }
        .stats .note { font-size: 7.5px; color: #888; }

        /* Tabel data */
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #1e3a5f; color: #fff; font-size: 8.5px; text-align: left; padding: 5px 6px; }
        table.data td { border-bottom: 1px solid #e5e7eb; padding: 4px 6px; vertical-align: middle; font-size: 9px; }
        table.data tr:nth-child(even) td { background: #f8fafc; }
        .c { text-align: center !important; }
        .r { text-align: right !important; }
        .muted { color: #999; }

        /* Bar chart sederhana */
        .bar-track { background: #e5e7eb; height: 8px; width: 100%; }
        .bar-fill { background: #93c5fd; height: 8px; }
        .bar-fill.current { background: #2563eb; }
        .bar-fill.done { background: #16a34a; }

        .two-col { width: 100%; border-collapse: collapse; }
        .two-col > tbody > tr > td { vertical-align: top; }

        .badge { font-size: 7.5px; font-weight: bold; padding: 1px 5px; border-radius: 6px; white-space: nowrap; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-in_progress { background: #dbeafe; color: #1e40af; }
        .badge-resolved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }

        .avoid-break { page-break-inside: avoid; }
    </style>
</head>
<body>

@php
    $months      = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $maxMonthly  = max(1, max($monthlyData));
    $pctResolved = $stats['total'] > 0 ? round(($stats['resolved'] / $stats['total']) * 100) : 0;
    $isCurrentYear = (int) $period === (int) now()->year;
    $sourceRows  = collect($sourceOptions)
        ->map(fn ($label, $key) => ['label' => $label, 'count' => $stats[$key] ?? 0])
        ->filter(fn ($row) => $row['count'] > 0);
    $sourceTotal = max(1, $sourceRows->sum('count'));
@endphp

<div class="doc-footer">
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td>SIPEKA &mdash; RSUD Oto Iskandar Di Nata &bull; Dicetak {{ now()->format('d/m/Y H:i') }} oleh {{ $printedBy }}</td>
            <td style="text-align:right;">Halaman <span class="pagenum"></span></td>
        </tr>
    </table>
</div>

@include('pdf.partials.kop')

<h1>Rekapitulasi Dashboard SIPEKA</h1>
<div class="subtitle">Sistem Pelaporan Keluhan Pelanggan &mdash; Periode {{ $period }}</div>
<div class="printed">Dicetak pada {{ now()->format('d/m/Y H:i') }} oleh {{ $printedBy }}</div>

{{-- RINGKASAN --}}
<div class="section-title">Ringkasan Keluhan</div>
<table class="stats">
    <tr>
        <td>
            <div class="num" style="color:#2563eb;">{{ $stats['total'] }}</div>
            <div class="lbl">Total Keluhan</div>
            <div class="note">Periode {{ $period }}</div>
        </td>
        <td style="border-top-color:#f97316;">
            <div class="num" style="color:#ea580c;">{{ $stats['not_forwarded'] }}</div>
            <div class="lbl">Belum Diteruskan</div>
            <div class="note">Belum ke bidang</div>
        </td>
        <td style="border-top-color:#eab308;">
            <div class="num" style="color:#ca8a04;">{{ $stats['waiting_response'] }}</div>
            <div class="lbl">Menunggu Tanggapan</div>
            <div class="note">Sudah diteruskan</div>
        </td>
        <td style="border-top-color:#16a34a;">
            <div class="num" style="color:#16a34a;">{{ $stats['resolved'] }}</div>
            <div class="lbl">Selesai</div>
            <div class="note">{{ $pctResolved }}% terselesaikan</div>
        </td>
    </tr>
</table>

{{-- TREN BULANAN + RINGKASAN STATUS --}}
<table class="two-col avoid-break" style="margin-top:4px;">
    <tr>
        <td style="width:60%; padding-right:10px;">
            <div class="section-title">Tren Keluhan Bulanan {{ $period }}</div>
            <table class="data">
                <thead>
                    <tr>
                        <th style="width:70px;">Bulan</th>
                        <th>Grafik</th>
                        <th class="r" style="width:42px;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($monthlyData as $m => $count)
                    <tr>
                        <td>{{ $months[$m - 1] }}</td>
                        <td>
                            <div class="bar-track">
                                @if($count > 0)
                                <div class="bar-fill {{ $isCurrentYear && $m === now()->month ? 'current' : '' }}"
                                     style="width: {{ round(($count / $maxMonthly) * 100) }}%;"></div>
                                @endif
                            </div>
                        </td>
                        <td class="r"><strong>{{ $count }}</strong></td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="2"><strong>Total</strong></td>
                        <td class="r"><strong>{{ array_sum($monthlyData) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </td>
        <td style="width:40%; padding-left:10px;">
            <div class="section-title">Ringkasan Status</div>
            <table class="data">
                <thead>
                    <tr><th>Status</th><th class="r" style="width:42px;">Jumlah</th></tr>
                </thead>
                <tbody>
                    <tr><td>Belum Diteruskan</td><td class="r">{{ $stats['not_forwarded'] }}</td></tr>
                    <tr><td>Menunggu Tanggapan</td><td class="r">{{ $stats['waiting_response'] }}</td></tr>
                    <tr><td>Sudah Ditanggapi</td><td class="r">{{ $stats['total'] - $stats['not_forwarded'] - $stats['waiting_response'] }}</td></tr>
                    <tr><td>Selesai</td><td class="r">{{ $stats['resolved'] }}</td></tr>
                    <tr><td>Ditolak</td><td class="r">{{ $stats['rejected'] }}</td></tr>
                </tbody>
            </table>

            <div class="section-title">Sumber Keluhan</div>
            @if($sourceRows->isEmpty())
                <p class="muted" style="text-align:center; margin:6px 0;">Belum ada keluhan pada periode ini.</p>
            @else
            <table class="data">
                <thead>
                    <tr><th>Sumber</th><th class="r" style="width:36px;">Jml</th><th class="r" style="width:34px;">%</th></tr>
                </thead>
                <tbody>
                    @foreach($sourceRows as $row)
                    <tr>
                        <td>{{ $row['label'] }}</td>
                        <td class="r">{{ $row['count'] }}</td>
                        <td class="r">{{ round(($row['count'] / $sourceTotal) * 100) }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </td>
    </tr>
</table>

{{-- MONITORING PER BIDANG --}}
<div class="section-title">Monitoring Tindak Lanjut Per Bidang</div>
@if($departmentStats->isEmpty())
    <p class="muted" style="text-align:center; margin:6px 0;">Belum ada keluhan yang diteruskan ke bidang pada periode ini.</p>
@else
<table class="data">
    <thead>
        <tr>
            <th>Bidang / Unit</th>
            <th class="c" style="width:45px;">Total</th>
            <th class="c" style="width:60px;">Ditanggapi</th>
            <th class="c" style="width:45px;">Belum</th>
            <th style="width:150px;">Progress</th>
        </tr>
    </thead>
    <tbody>
        @foreach($departmentStats->sortByDesc('pending') as $dept)
        @php $pctDept = $dept['total'] > 0 ? round(($dept['responded'] / $dept['total']) * 100) : 0; @endphp
        <tr class="avoid-break">
            <td>{{ $dept['name'] }}</td>
            <td class="c">{{ $dept['total'] }}</td>
            <td class="c" style="color:#16a34a;">{{ $dept['responded'] }}</td>
            <td class="c">{{ $dept['pending'] > 0 ? $dept['pending'] : '-' }}</td>
            <td>
                <table style="width:100%; border-collapse:collapse;">
                    <tr>
                        <td style="border:none; padding:0; background:none;">
                            <div class="bar-track">
                                @if($pctDept > 0)
                                <div class="bar-fill {{ $pctDept == 100 ? 'done' : 'current' }}" style="width: {{ $pctDept }}%;"></div>
                                @endif
                            </div>
                        </td>
                        <td style="border:none; padding:0 0 0 5px; width:30px; text-align:right; background:none;">{{ $pctDept }}%</td>
                    </tr>
                </table>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- KELUHAN TERBARU --}}
<div class="section-title">Keluhan Terbaru</div>
@if($recentComplaints->isEmpty())
    <p class="muted" style="text-align:center; margin:6px 0;">Belum ada keluhan di periode {{ $period }}.</p>
@else
<table class="data">
    <thead>
        <tr>
            <th style="width:110px;">Nomor Keluhan</th>
            <th style="width:62px;">Tanggal</th>
            <th>Nama Pelapor</th>
            <th>Bidang Tujuan</th>
            <th class="c" style="width:62px;">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($recentComplaints as $complaint)
        <tr class="avoid-break">
            <td style="font-family: monospace; font-size:8.5px;">{{ $complaint->complaint_number }}</td>
            <td>{{ $complaint->created_at->format('d/m/Y') }}</td>
            <td>{{ \Illuminate\Support\Str::limit($complaint->reporter_name, 30) }}</td>
            <td>{{ $complaint->assignedToDepartment->name ?? 'Belum diteruskan' }}</td>
            <td class="c"><span class="badge badge-{{ $complaint->status }}">{{ $complaint->status_label }}</span></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

</body>
</html>
