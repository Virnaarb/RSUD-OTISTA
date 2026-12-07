@extends('layouts.app')

@section('title', 'Laporan Keluhan')
@section('page-title', 'Laporan Keluhan')
@section('page-subtitle', 'Rekapitulasi dan analisis keluhan masyarakat')

@section('content')

@php $user = Auth::user(); @endphp

<style>
    @media print {
        .no-print { display: none !important; }
        .print-only { display: block !important; }
        body { font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 4px 6px; font-size: 11px; }
        .bg-white { background: white !important; }
        .rounded-xl, .shadow-sm { border-radius: 0 !important; box-shadow: none !important; }
    }
    .print-only { display: none; }
</style>

{{-- FORM FILTER --}}
<div class="bg-white rounded-xl shadow-sm p-5 mb-5 no-print">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-filter text-blue-600"></i> Filter Laporan
    </h3>
    <form method="GET" action="{{ route('sipeka.reports.index') }}">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-4">
            {{-- Tanggal Mulai --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Mulai</label>
                <input type="date" name="date_from"
                       value="{{ $filters['date_from'] ?? '' }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            {{-- Tanggal Akhir --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tanggal Akhir</label>
                <input type="date" name="date_to"
                       value="{{ $filters['date_to'] ?? '' }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            {{-- Tahun --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tahun</label>
                <select name="year" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">— Semua Tahun —</option>
                    @foreach($yearRange as $yr)
                    <option value="{{ $yr }}" {{ ($filters['year'] ?? $period) == $yr ? 'selected' : '' }}>
                        {{ $yr }}
                    </option>
                    @endforeach
                </select>
            </div>
            {{-- Sumber Keluhan --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Sumber Keluhan</label>
                <select name="source" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">— Semua Sumber —</option>
                    @foreach($sourceOptions as $key => $label)
                    <option value="{{ $key }}" {{ ($filters['source'] ?? '') == $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                    @endforeach
                </select>
            </div>
            {{-- Bidang/Unit --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Bidang / Unit</label>
                @if($isBidang)
                {{-- Kepala Bidang: otomatis filter ke bidangnya, tidak bisa diubah --}}
                <input type="hidden" name="department_id" value="{{ $filters['department_id'] ?? '' }}">
                <input type="text"
                       value="{{ $departments->find($filters['department_id'] ?? null)?->name ?? 'Bidang Anda' }}"
                       disabled
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 text-gray-500">
                @else
                <select name="department_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">— Semua Bidang —</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ ($filters['department_id'] ?? '') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                    @endforeach
                </select>
                @endif
            </div>
            {{-- Status --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">— Semua Status —</option>
                    <option value="pending"     {{ ($filters['status'] ?? '') == 'pending'     ? 'selected' : '' }}>Menunggu</option>
                    <option value="in_progress" {{ ($filters['status'] ?? '') == 'in_progress' ? 'selected' : '' }}>Diproses</option>
                    <option value="resolved"    {{ ($filters['status'] ?? '') == 'resolved'    ? 'selected' : '' }}>Selesai</option>
                    <option value="rejected"    {{ ($filters['status'] ?? '') == 'rejected'    ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            {{-- Kategori --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Kategori Keluhan</label>
                <select name="complaint_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">— Semua Kategori —</option>
                    @foreach($complaintTypes as $type)
                    <option value="{{ $type }}" {{ ($filters['complaint_type'] ?? '') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-search"></i> Tampilkan Data
            </button>
            <a href="{{ route('sipeka.reports.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium px-5 py-2.5 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-times"></i> Reset
            </a>
        </div>
    </form>
</div>

@if($hasFilter)

{{-- RINGKASAN STATISTIK --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-5">
    <div class="bg-white rounded-xl shadow-sm p-4 border-t-4 border-blue-500 text-center">
        <p class="text-2xl font-bold text-blue-600">{{ $statistics['total'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Total</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 border-t-4 border-yellow-500 text-center">
        <p class="text-2xl font-bold text-yellow-600">{{ $statistics['pending'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Menunggu Tanggapan</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 border-t-4 border-indigo-500 text-center">
        <p class="text-2xl font-bold text-indigo-600">{{ $statistics['in_progress'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Sudah Ditanggapi</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 border-t-4 border-green-500 text-center">
        <p class="text-2xl font-bold text-green-600">{{ $statistics['resolved'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Selesai</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 border-t-4 border-red-400 text-center">
        <p class="text-2xl font-bold text-red-500">{{ $statistics['rejected'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Ditolak</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 border-t-4 border-teal-500 text-center">
        <p class="text-2xl font-bold text-teal-600">{{ $statistics['completion_pct'] }}%</p>
        <p class="text-xs text-gray-500 mt-1">Terselesaikan</p>
    </div>
</div>

{{-- TOMBOL EXPORT --}}
@if($complaints->isNotEmpty())
<div class="flex items-center gap-2 mb-4 no-print">
    <a href="{{ route('sipeka.reports.export.excel', request()->query()) }}"
       class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition">
        <i class="fas fa-file-excel"></i> Export Excel
    </a>
    <a href="{{ route('sipeka.reports.export.pdf', request()->query()) }}"
       class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>
    <a href="{{ route('sipeka.reports.export.pdf', array_merge(request()->query(), ['preview' => 1])) }}"
       target="_blank" rel="noopener"
       class="bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition">
        <i class="fas fa-print"></i> Cetak
    </a>
    <span class="text-sm text-gray-500 ml-2">{{ $complaints->count() }} data ditemukan</span>
</div>
@endif

{{-- TABEL KELUHAN --}}
@if($complaints->isEmpty())
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
        <i class="fas fa-search text-gray-400 text-2xl"></i>
    </div>
    <p class="text-gray-600 font-medium mb-1">Tidak ada data</p>
    <p class="text-sm text-gray-400">Tidak ada data keluhan yang sesuai dengan filter yang dipilih.</p>
</div>
@else
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide border-b border-gray-200">
                    <th class="text-left px-4 py-3 font-medium">No</th>
                    <th class="text-left px-4 py-3 font-medium">Nomor Keluhan</th>
                    <th class="text-left px-4 py-3 font-medium">Tanggal</th>
                    <th class="text-left px-4 py-3 font-medium">Nama Pelapor</th>
                    <th class="text-left px-4 py-3 font-medium">Sumber</th>
                    <th class="text-left px-4 py-3 font-medium">Kategori</th>
                    <th class="text-left px-4 py-3 font-medium">Bidang Tujuan</th>
                    <th class="text-left px-4 py-3 font-medium">Status</th>
                    <th class="text-center px-4 py-3 font-medium no-print">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($complaints as $i => $complaint)
                @php
                    $statusBadge = [
                        'pending'     => 'bg-yellow-100 text-yellow-700',
                        'in_progress' => 'bg-blue-100 text-blue-700',
                        'resolved'    => 'bg-green-100 text-green-700',
                        'rejected'    => 'bg-red-100 text-red-700',
                    ];
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                    <td class="px-4 py-3">
                        <span class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded">
                            {{ $complaint->complaint_number }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs whitespace-nowrap">
                        {{ $complaint->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">
                        {{ Str::limit($complaint->reporter_name, 20) }}
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $complaint->source_label }}</td>
                    <td class="px-4 py-3 text-gray-600 text-xs">{{ ucfirst($complaint->complaint_type ?? '-') }}</td>
                    <td class="px-4 py-3 text-gray-700 text-xs">
                        {{ $complaint->assignedToDepartment->name ?? '—' }}
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $statusBadge[$complaint->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $complaint->status_label }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center no-print">
                        <a href="{{ route('sipeka.complaints.show', $complaint) }}"
                           class="text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- Footer tabel --}}
    <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 text-xs text-gray-500 flex items-center justify-between no-print">
        <span>Menampilkan {{ $complaints->count() }} keluhan</span>
        <div class="flex gap-2">
            <a href="{{ route('sipeka.reports.export.excel', request()->query()) }}"
               class="text-green-600 hover:underline flex items-center gap-1">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <span class="text-gray-300">|</span>
            <a href="{{ route('sipeka.reports.export.pdf', request()->query()) }}"
               class="text-red-600 hover:underline flex items-center gap-1">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
        </div>
    </div>
</div>
@endif

@else
{{-- Belum ada filter diterapkan --}}
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-chart-pie text-blue-500 text-2xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-700 mb-2">Pilih Filter untuk Menampilkan Data</h3>
    <p class="text-sm text-gray-400">Gunakan form filter di atas untuk menentukan periode, bidang, status, atau kategori keluhan yang ingin ditampilkan.</p>
</div>
@endif

@endsection
