<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keluhan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 16px;
        }
        .header p {
            margin: 3px 0;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-in_progress { background-color: #dbeafe; color: #1e40af; }
        .status-resolved { background-color: #d1fae5; color: #065f46; }
        .status-rejected { background-color: #fee2e2; color: #991b1b; }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RSUD OTO ISKANDAR DI NATA BANDUNG</h1>
        <p>LAPORAN DATA KELUHAN (SIPEKA)</p>
        <p>Periode: {{ now()->format('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">No. Laporan</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 15%;">Pelapor</th>
                <th style="width: 10%;">Jenis</th>
                <th style="width: 20%;">Keluhan</th>
                <th style="width: 15%;">Bagian</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 5%;">Prioritas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $index => $complaint)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $complaint->complaint_number }}</td>
                <td>{{ $complaint->created_at->format('d/m/Y') }}</td>
                <td>{{ $complaint->reporter_name }}</td>
                <td>{{ ucfirst($complaint->complaint_type) }}</td>
                <td>{{ \Str::limit($complaint->complaint_description, 50) }}</td>
                <td>{{ $complaint->assignedToDepartment->name ?? '-' }}</td>
                <td><span class="status-badge status-{{ $complaint->status }}">{{ $complaint->status_label }}</span></td>
                <td>{{ $complaint->priority_label }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Laporan: {{ $complaints->count() }}</p>
        <p>Dokumen ini dicetak pada {{ now()->format('d F Y H:i') }}</p>
        <p>&copy; {{ date('Y') }} RSUD OTO ISKANDAR DI NATA BANDUNG</p>
    </div>
</body>
</html>
