<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:x="urn:schemas-microsoft-com:office:excel"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
        }
        .header-rs {
            background-color: #1e3a5f;
            color: white;
            font-size: 13pt;
            font-weight: bold;
            text-align: center;
            padding: 8px;
        }
        .header-sub {
            background-color: #1e3a5f;
            color: #cdd6f4;
            font-size: 10pt;
            text-align: center;
            padding: 4px;
        }
        .judul-laporan {
            background-color: #2563eb;
            color: white;
            font-size: 12pt;
            font-weight: bold;
            text-align: center;
            padding: 6px;
        }
        .filter-row {
            background-color: #eff6ff;
            color: #1e3a5f;
            font-size: 9pt;
            padding: 4px 8px;
            border: 1px solid #bfdbfe;
        }
        /* Statistik */
        .stat-header {
            background-color: #1e3a5f;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 10pt;
            padding: 6px;
            border: 1px solid #1e3a5f;
        }
        .stat-total    { background-color: #dbeafe; color: #1e40af; font-size: 16pt; font-weight: bold; text-align: center; border: 1px solid #93c5fd; }
        .stat-pending  { background-color: #fef3c7; color: #92400e; font-size: 16pt; font-weight: bold; text-align: center; border: 1px solid #fcd34d; }
        .stat-progress { background-color: #e0e7ff; color: #3730a3; font-size: 16pt; font-weight: bold; text-align: center; border: 1px solid #a5b4fc; }
        .stat-resolved { background-color: #d1fae5; color: #065f46; font-size: 16pt; font-weight: bold; text-align: center; border: 1px solid #6ee7b7; }
        .stat-rejected { background-color: #fee2e2; color: #991b1b; font-size: 16pt; font-weight: bold; text-align: center; border: 1px solid #fca5a5; }
        .stat-pct      { background-color: #ccfbf1; color: #0f766e; font-size: 16pt; font-weight: bold; text-align: center; border: 1px solid #99f6e4; }
        .stat-label    { font-size: 9pt; text-align: center; color: #555; font-weight: bold; padding: 3px; }
        /* Tabel keluhan */
        .tbl-head {
            background-color: #1e3a5f;
            color: white;
            font-weight: bold;
            font-size: 10pt;
            text-align: center;
            border: 1px solid #1e3a5f;
            padding: 6px 8px;
            mso-number-format: "\@";
        }
        .tbl-row-even {
            background-color: #f8fafc;
        }
        .tbl-row-odd {
            background-color: #ffffff;
        }
        td.cell {
            border: 1px solid #e2e8f0;
            padding: 5px 8px;
            vertical-align: middle;
            font-size: 9pt;
        }
        td.cell-center {
            border: 1px solid #e2e8f0;
            padding: 5px 8px;
            text-align: center;
            vertical-align: middle;
            font-size: 9pt;
        }
        td.cell-mono {
            border: 1px solid #e2e8f0;
            padding: 5px 8px;
            font-family: "Courier New", monospace;
            font-size: 8.5pt;
            background-color: #f8fafc;
            mso-number-format: "\@";
        }
        /* Badge status */
        .badge-pending    { background-color: #fef3c7; color: #92400e; font-weight: bold; text-align: center; padding: 3px 8px; border: 1px solid #fcd34d; }
        .badge-in_progress{ background-color: #dbeafe; color: #1e40af; font-weight: bold; text-align: center; padding: 3px 8px; border: 1px solid #93c5fd; }
        .badge-resolved   { background-color: #d1fae5; color: #065f46; font-weight: bold; text-align: center; padding: 3px 8px; border: 1px solid #6ee7b7; }
        .badge-rejected   { background-color: #fee2e2; color: #991b1b; font-weight: bold; text-align: center; padding: 3px 8px; border: 1px solid #fca5a5; }
        /* Priority */
        .prio-urgent { background-color: #fee2e2; color: #991b1b; font-weight: bold; text-align: center; }
        .prio-high   { background-color: #ffedd5; color: #9a3412; font-weight: bold; text-align: center; }
        .prio-medium { background-color: #fef9c3; color: #854d0e; text-align: center; }
        .prio-low    { background-color: #f1f5f9; color: #64748b; text-align: center; }
        /* Footer */
        .footer-row {
            background-color: #f1f5f9;
            color: #64748b;
            font-size: 9pt;
            text-align: center;
            padding: 5px;
            border-top: 2px solid #1e3a5f;
        }
        .section-spacer { height: 10px; }
    </style>
</head>
<body>

<table width="100%" cellpadding="0" cellspacing="0">
    {{-- KOP --}}
    <tr>
        <td colspan="10" class="header-rs">
            RUMAH SAKIT UMUM DAERAH OTO ISKANDAR DI NATA
        </td>
    </tr>
    <tr>
        <td colspan="10" class="header-sub">
            PEMERINTAH KABUPATEN BANDUNG &bull; Jl. Raya Soreang KM 17 Soreang, Kab. Bandung 40912
        </td>
    </tr>
    <tr><td colspan="10" style="height:6px;"></td></tr>

    {{-- Judul --}}
    <tr>
        <td colspan="10" class="judul-laporan">
            LAPORAN KELUHAN MASYARAKAT
        </td>
    </tr>

    {{-- Info filter --}}
    <tr>
        <td colspan="10" class="filter-row">
            <b>Filter:</b>
            {{ empty($filterLabels) ? 'Semua Data — Periode ' . $period : implode('  |  ', $filterLabels) }}
            &nbsp;&nbsp;&bull;&nbsp;&nbsp;
            <b>Dicetak:</b> {{ now()->format('d F Y H:i') }}
        </td>
    </tr>
    <tr><td colspan="10" class="section-spacer"></td></tr>

    {{-- Header statistik --}}
    <tr>
        <td class="stat-header">Total</td>
        <td class="stat-header">Menunggu</td>
        <td class="stat-header">Diproses</td>
        <td class="stat-header">Selesai</td>
        <td class="stat-header">Ditolak</td>
        <td class="stat-header">% Selesai</td>
        <td colspan="4"></td>
    </tr>
    {{-- Nilai statistik --}}
    <tr>
        <td class="stat-total">{{ $statistics['total'] }}</td>
        <td class="stat-pending">{{ $statistics['pending'] }}</td>
        <td class="stat-progress">{{ $statistics['in_progress'] }}</td>
        <td class="stat-resolved">{{ $statistics['resolved'] }}</td>
        <td class="stat-rejected">{{ $statistics['rejected'] }}</td>
        <td class="stat-pct">{{ $statistics['completion_pct'] }}%</td>
        <td colspan="4"></td>
    </tr>
    <tr>
        <td class="stat-label">Keluhan</td>
        <td class="stat-label">Belum Ditangani</td>
        <td class="stat-label">Sedang Diproses</td>
        <td class="stat-label">Sudah Selesai</td>
        <td class="stat-label">Ditolak</td>
        <td class="stat-label">Terselesaikan</td>
        <td colspan="4"></td>
    </tr>
    <tr><td colspan="10" class="section-spacer"></td></tr>

    {{-- Header tabel --}}
    <tr>
        <td class="tbl-head" width="30">No</td>
        <td class="tbl-head" width="110">Nomor Keluhan</td>
        <td class="tbl-head" width="70">Tanggal</td>
        <td class="tbl-head" width="100">Nama Pelapor</td>
        <td class="tbl-head" width="90">Sumber</td>
        <td class="tbl-head" width="80">Kategori</td>
        <td class="tbl-head" width="200">Deskripsi Keluhan</td>
        <td class="tbl-head" width="110">Bidang Tujuan</td>
        <td class="tbl-head" width="70">Status</td>
        <td class="tbl-head" width="65">Prioritas</td>
    </tr>

    {{-- Data keluhan --}}
    @forelse($complaints as $i => $c)
    @php
        $rowClass = $i % 2 === 0 ? 'tbl-row-even' : 'tbl-row-odd';
        $statusClass = match($c->status) {
            'pending'     => 'badge-pending',
            'in_progress' => 'badge-in_progress',
            'resolved'    => 'badge-resolved',
            'rejected'    => 'badge-rejected',
            default       => '',
        };
        $prioClass = match($c->priority) {
            'urgent' => 'prio-urgent',
            'high'   => 'prio-high',
            'medium' => 'prio-medium',
            'low'    => 'prio-low',
            default  => '',
        };
        $statusLabel = match($c->status) {
            'pending'     => 'Menunggu',
            'in_progress' => 'Diproses',
            'resolved'    => 'Selesai',
            'rejected'    => 'Ditolak',
            default       => $c->status,
        };
        $prioLabel = match($c->priority) {
            'urgent' => '🔴 Mendesak',
            'high'   => '🟠 Tinggi',
            'medium' => '🟡 Sedang',
            'low'    => '⚪ Rendah',
            default  => $c->priority ?? '-',
        };
        $desc = str_replace(["\r\n", "\r", "\n"], ' ', $c->complaint_description ?? '');
    @endphp
    <tr class="{{ $rowClass }}">
        <td class="cell-center">{{ $i + 1 }}</td>
        <td class="cell-mono">{{ $c->complaint_number }}</td>
        <td class="cell-center">{{ $c->created_at->format('d/m/Y') }}</td>
        <td class="cell">{{ $c->reporter_name }}</td>
        <td class="cell">{{ $c->source_label }}</td>
        <td class="cell">{{ ucfirst($c->complaint_type ?? '-') }}</td>
        <td class="cell">{{ \Str::limit($desc, 120) }}</td>
        <td class="cell">{{ $c->assignedToDepartment->name ?? 'Belum Diteruskan' }}</td>
        <td class="{{ $statusClass }}" style="border:1px solid #e2e8f0; padding:5px 8px; text-align:center; font-size:9pt; font-weight:bold;">
            {{ $statusLabel }}
        </td>
        <td class="{{ $prioClass }}" style="border:1px solid #e2e8f0; padding:5px 8px; font-size:9pt;">
            {{ $prioLabel }}
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="10" style="text-align:center; padding:20px; color:#999; border:1px solid #e2e8f0;">
            Tidak ada data keluhan yang sesuai dengan filter yang dipilih.
        </td>
    </tr>
    @endforelse

    {{-- Footer --}}
    <tr><td colspan="10" class="section-spacer"></td></tr>
    <tr>
        <td colspan="10" class="footer-row">
            Laporan ini digenerate otomatis oleh Sistem SIPEKA &bull; RSUD Oto Iskandar Dinata &bull; {{ now()->format('d F Y H:i') }}
        </td>
    </tr>
</table>

</body>
</html>
