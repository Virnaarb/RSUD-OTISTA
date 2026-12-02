@extends('layouts.app')

@section('title', 'Laporan Departemen - ' . $department->name)
@section('page-title', 'Laporan Departemen')
@section('page-subtitle', $department->name)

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
    $followupColors = [
        'belum'   => 'bg-red-100 text-red-700',
        'proses'  => 'bg-yellow-100 text-yellow-700',
        'selesai' => 'bg-green-100 text-green-700',
    ];
    $followupLabels = [
        'belum'   => 'Belum',
        'proses'  => 'Diproses',
        'selesai' => 'Selesai',
    ];
@endphp

<!-- Filter -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-5">
    <form method="GET" action="{{ route('reports.department', $department) }}" class="flex flex-wrap items-end gap-4">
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
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i class="fas fa-filter"></i> Tampilkan
        </button>
        <a href="{{ route('reports.department.export', ['department' => $department->id, 'month' => $month, 'year' => $year]) }}"
           class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </form>
</div>

<!-- Judul -->
<div class="mb-5">
    <h2 class="text-xl font-bold text-gray-800">{{ $department->name }}</h2>
    <p class="text-sm text-gray-500 mt-1">Laporan lengkap keluhan yang diterima beserta seluruh respons — {{ $periodLabel }}</p>
</div>

<!-- Statistik -->
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-gray-800">{{ $statistics['total'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Total Diterima</div>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        <div class="text-2xl font-bold text-blue-600">{{ $statistics['answered'] }}</div>
        <div class="text-xs text-gray-500 mt-1">Sudah Direspons</div>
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
    <div class="bg-white rounded-xl shadow-sm p-4 text-center">
        @php $unanswered = $statistics['total'] - $statistics['answered']; @endphp
        <div class="text-2xl font-bold text-orange-500">{{ $unanswered }}</div>
        <div class="text-xs text-gray-500 mt-1">Belum Direspons</div>
    </div>
</div>

@if($complaints->isEmpty())
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <i class="fas fa-inbox text-gray-300 text-5xl mb-3"></i>
    <p class="text-gray-500">Tidak ada keluhan untuk {{ $department->name }} pada periode {{ $periodLabel }}</p>
</div>
@else

<!-- Daftar Keluhan + Respons Lengkap -->
<div class="space-y-4">
    @foreach($complaints as $i => $complaint)
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Header Tiket -->
        <div class="px-5 py-4 border-b border-gray-100 flex items-start justify-between gap-4">
            <div class="flex items-start gap-4">
                <span class="text-gray-400 text-sm font-bold w-6 flex-shrink-0 mt-0.5">{{ $i + 1 }}</span>
                <div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <a href="{{ route('sipeka.complaints.show', $complaint) }}"
                           class="font-mono text-sm text-blue-600 hover:underline font-bold">
                            {{ $complaint->complaint_number }}
                        </a>
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$complaint->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $statusLabels[$complaint->status] ?? $complaint->status }}
                        </span>
                        <span class="text-xs text-gray-400">{{ $complaint->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="mt-1 text-sm font-semibold text-gray-800">{{ $complaint->reporter_name }}</div>
                    <div class="mt-1 text-sm text-gray-600">{{ $complaint->complaint_description }}</div>
                    @if($complaint->complaint_location)
                    <div class="mt-1 text-xs text-gray-400">
                        <i class="fas fa-map-marker-alt mr-1"></i>{{ $complaint->complaint_location }}
                    </div>
                    @endif
                </div>
            </div>
            <div class="text-right flex-shrink-0">
                <div class="text-xs text-gray-400">Diinput oleh</div>
                <div class="text-xs font-medium text-gray-600">{{ $complaint->creator->name ?? '-' }}</div>
                <div class="mt-1">
                    <span class="text-xs px-2 py-0.5 bg-gray-100 text-gray-600 rounded-full">
                        {{ ucfirst($complaint->complaint_type) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Respons / Tindak Lanjut -->
        @if($complaint->responses->count() > 0)
        <div class="px-5 py-4 bg-green-50">
            <div class="text-xs font-semibold text-green-700 uppercase tracking-wide mb-3 flex items-center gap-2">
                <i class="fas fa-reply"></i> Tindak Lanjut ({{ $complaint->responses->count() }} respons)
            </div>
            <div class="space-y-3">
                @foreach($complaint->responses as $response)
                <div class="bg-white rounded-lg border border-green-200 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-xs font-semibold text-gray-700">
                            {{ $response->user->name ?? '-' }}
                            <span class="text-gray-400 font-normal ml-1">({{ $response->user->department->name ?? '-' }})</span>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($response->followup_status)
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $followupColors[$response->followup_status] ?? 'bg-gray-100' }}">
                                {{ $followupLabels[$response->followup_status] ?? $response->followup_status }}
                            </span>
                            @endif
                            <span class="text-xs text-gray-400">{{ $response->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                        @if($response->followup_action)
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">Tindak Lanjut:</span>
                            <p class="text-gray-800 bg-blue-50 p-2 rounded text-xs">{{ $response->followup_action }}</p>
                        </div>
                        @endif
                        @if($response->followup_result)
                        <div>
                            <span class="text-xs text-gray-500 block mb-1">Hasil Perbaikan:</span>
                            <p class="text-gray-800 bg-green-50 p-2 rounded text-xs">{{ $response->followup_result }}</p>
                        </div>
                        @endif
                        @if($response->response_text)
                        <div class="md:col-span-2">
                            <span class="text-xs text-gray-500 block mb-1">Catatan:</span>
                            <p class="text-gray-700 text-xs italic">{{ $response->response_text }}</p>
                        </div>
                        @endif
                    </div>
                    @if($response->followup_by || $response->followup_date)
                    <div class="mt-2 pt-2 border-t border-gray-100 flex gap-4 text-xs text-gray-400">
                        @if($response->followup_by)
                        <span><i class="fas fa-user mr-1"></i>{{ $response->followup_by }}</span>
                        @endif
                        @if($response->followup_date)
                        <span><i class="fas fa-calendar mr-1"></i>{{ $response->followup_date->format('d/m/Y') }}</span>
                        @endif
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="px-5 py-3 bg-orange-50 text-xs text-orange-600 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            Belum ada tindak lanjut dari unit ini
        </div>
        @endif
    </div>
    @endforeach
</div>
@endif

@endsection
