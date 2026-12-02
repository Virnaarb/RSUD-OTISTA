@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Bulanan')
@section('page-subtitle', 'Rekap keluhan yang telah ditindaklanjuti')

@section('content')

@php
    $statusColors = [
        'pending'     => 'bg-yellow-100 text-yellow-700',
        'in_progress' => 'bg-blue-100 text-blue-700',
        'resolved'    => 'bg-green-100 text-green-700',
        'rejected'    => 'bg-red-100 text-red-700',
    ];
    $statusLabels = [
        'pending'     => 'Menunggu',
        'in_progress' => 'Diproses',
        'resolved'    => 'Selesai',
        'rejected'    => 'Ditolak',
    ];
@endphp

<!-- Filter -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-5">
    <form method="GET" action="{{ route('reports.monthly') }}" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Bulan</label>
            <select name="month" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                @foreach($months as $num => $label)
                <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Tahun</label>
            <select name="year" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Sumber Keluhan</label>
            <select name="source" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Sumber</option>
                @foreach($sourceOptions as $sourceValue => $sourceOptionLabel)
                <option value="{{ $sourceValue }}" {{ $source == $sourceValue ? 'selected' : '' }}>{{ $sourceOptionLabel }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i class="fas fa-filter"></i> Tampilkan
        </button>
        <a href="{{ route('reports.monthly.export', ['month' => $month, 'year' => $year, 'source' => $source]) }}"
           class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </form>
</div>

<!-- Judul Periode -->
<div class="mb-5">
    <h2 class="text-xl font-bold text-gray-800">Laporan Bulanan — {{ $periodLabel }}</h2>
    <p class="text-sm text-gray-500 mt-1">
        Menampilkan keluhan yang sudah mendapat tindak lanjut dari unit/bidang terkait
        @if($sourceLabel) &middot; Sumber: {{ $sourceLabel }} @endif
    </p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-gray-800">{{ $statistics['total'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Total Masuk</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-blue-600">{{ $statistics['answered'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Sudah Dijawab</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-yellow-600">{{ $statistics['pending'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Menunggu</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-blue-500">{{ $statistics['in_progress'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Diproses</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-green-600">{{ $statistics['resolved'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Selesai</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-red-600">{{ $statistics['rejected'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Ditolak</div>
    </div>
</div>

@if($complaints->isEmpty())
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <i class="fas fa-inbox text-gray-300 text-5xl mb-3"></i>
    <p class="text-gray-500">
        Tidak ada keluhan yang sudah ditindaklanjuti pada periode {{ $periodLabel }}
        @if($sourceLabel) dengan sumber {{ $sourceLabel }} @endif
    </p>
</div>
@else

<!-- Tabel Laporan -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
            <i class="fas fa-list-alt text-blue-600"></i>
            Daftar Keluhan yang Sudah Dijawab
            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full ml-1">{{ $complaints->count() }}</span>
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left w-8">No</th>
                    <th class="px-4 py-3 text-left">No. Tiket</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Sumber</th>
                    <th class="px-4 py-3 text-left">Pelapor</th>
                    <th class="px-4 py-3 text-left">Keluhan</th>
                    <th class="px-4 py-3 text-left">Ditugaskan ke</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Tindak Lanjut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($complaints as $i => $complaint)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('sipeka.complaints.show', $complaint) }}"
                           class="font-mono text-xs text-blue-600 hover:underline font-semibold">
                            {{ $complaint->complaint_number }}
                        </a>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                        {{ $complaint->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-600 whitespace-nowrap">
                        {{ implode(', ', $complaint->source_labels) ?: 'Tidak diketahui' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-800 text-xs">{{ Str::limit($complaint->reporter_name, 20) }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-xs text-gray-600 max-w-xs">{{ Str::limit($complaint->complaint_description, 60) }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs text-gray-600">{{ Str::limit($complaint->assignedToDepartment->name ?? '-', 25) }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusColors[$complaint->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$complaint->status] ?? $complaint->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @php $lastResponse = $complaint->responses->last(); @endphp
                        @if($lastResponse)
                        <div class="text-xs text-gray-600 max-w-xs">
                            <span class="font-medium text-gray-700">{{ $lastResponse->user->name ?? '-' }}</span>
                            <br>
                            <span class="text-gray-400">{{ $lastResponse->created_at->format('d/m/Y') }}</span>
                            @if($lastResponse->followup_action)
                            <br>
                            <span class="text-green-700 italic">{{ Str::limit($lastResponse->followup_action, 50) }}</span>
                            @endif
                        </div>
                        @else
                        <span class="text-gray-300 text-xs">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
