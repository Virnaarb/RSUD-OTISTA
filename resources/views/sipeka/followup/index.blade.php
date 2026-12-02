@extends('layouts.app')

@section('title', 'Tindak Lanjut Keluhan')
@section('page-title', 'Tindak Lanjut Keluhan')
@section('page-subtitle', 'Keluhan yang sudah diteruskan namun belum ada tanggapan')

@section('content')

@php $user = Auth::user(); $isHumas = $user->hasAnyPermission(['*', 'view_all_complaints', 'receive_complaints']); @endphp

{{-- Header info --}}
<div class="flex items-center justify-between mb-5">
    <div class="flex items-center gap-3">
        @if($followupCount > 0)
        <div class="bg-orange-100 border border-orange-200 text-orange-700 text-sm font-semibold px-4 py-2 rounded-lg flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            {{ $followupCount }} keluhan menunggu tindak lanjut
        </div>
        @else
        <div class="bg-green-100 border border-green-200 text-green-700 text-sm font-semibold px-4 py-2 rounded-lg flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            Semua keluhan sudah ditanggapi
        </div>
        @endif
    </div>
    <div class="flex gap-2">
        <a href="{{ route('sipeka.complaints.index') }}"
           class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1.5 px-3 py-2 rounded-lg hover:bg-gray-100 transition">
            <i class="fas fa-list-alt"></i> Data Keluhan
        </a>
        @if($isHumas)
        <a href="{{ route('sipeka.complaints.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition">
            <i class="fas fa-plus"></i> Input Keluhan
        </a>
        @endif
    </div>
</div>

@if($complaints->isEmpty())
{{-- Empty State --}}
<div class="bg-white rounded-xl shadow-sm p-12 text-center">
    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="fas fa-check-circle text-green-500 text-3xl"></i>
    </div>
    <h3 class="text-lg font-semibold text-gray-700 mb-2">Semua Sudah Ditanggapi!</h3>
    <p class="text-gray-500 text-sm mb-5">Tidak ada keluhan yang menunggu tindak lanjut pada periode {{ $period }}.</p>
    @if($isHumas)
    <a href="{{ route('sipeka.complaints.create') }}"
       class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">
        <i class="fas fa-plus"></i> Input Keluhan Baru
    </a>
    @endif
</div>
@else
{{-- Tabel Tindak Lanjut --}}
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
            <i class="fas fa-tasks text-orange-500"></i>
            Daftar Keluhan Belum Ditanggapi
            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $followupCount }}</span>
        </h3>
        <p class="text-xs text-gray-400">Diurutkan: prioritas tertinggi → terlama masuk</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                    <th class="text-left px-5 py-3 font-medium">No</th>
                    <th class="text-left px-5 py-3 font-medium">Nomor Keluhan</th>
                    <th class="text-left px-5 py-3 font-medium">Tanggal Masuk</th>
                    <th class="text-left px-5 py-3 font-medium">Nama Pelapor</th>
                    <th class="text-left px-5 py-3 font-medium">Kategori</th>
                    @if($isHumas)
                    <th class="text-left px-5 py-3 font-medium">Bidang Tujuan</th>
                    @endif
                    <th class="text-left px-5 py-3 font-medium">Prioritas</th>
                    <th class="text-center px-5 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($complaints as $i => $complaint)
                @php
                    $priorityBadge = [
                        'urgent' => 'bg-red-100 text-red-700 border border-red-300',
                        'high'   => 'bg-orange-100 text-orange-700 border border-orange-300',
                        'medium' => 'bg-yellow-100 text-yellow-700 border border-yellow-300',
                        'low'    => 'bg-gray-100 text-gray-500 border border-gray-200',
                    ];
                    $priorityLabel = [
                        'urgent' => '🔴 Mendesak',
                        'high'   => '🟠 Tinggi',
                        'medium' => '🟡 Sedang',
                        'low'    => '⚪ Rendah',
                    ];
                    $isUrgent = in_array($complaint->priority, ['urgent', 'high']);
                @endphp
                <tr class="hover:bg-gray-50 transition {{ $isUrgent ? 'border-l-4 border-l-orange-400' : '' }}">
                    <td class="px-5 py-3 text-gray-400">{{ $i + 1 }}</td>
                    <td class="px-5 py-3">
                        <span class="font-mono text-xs text-gray-600 bg-gray-100 px-2 py-0.5 rounded">
                            {{ $complaint->complaint_number }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-gray-600">
                        {{ $complaint->created_at->format('d/m/Y') }}
                        <span class="block text-xs text-gray-400">{{ $complaint->created_at->diffForHumans() }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-800">{{ Str::limit($complaint->reporter_name, 25) }}</p>
                    </td>
                    <td class="px-5 py-3 text-gray-600">{{ ucfirst($complaint->complaint_type ?? '-') }}</td>
                    @if($isHumas)
                    <td class="px-5 py-3">
                        <span class="text-blue-700 font-medium">
                            {{ $complaint->assignedToDepartment->name ?? '-' }}
                        </span>
                    </td>
                    @endif
                    <td class="px-5 py-3">
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $priorityBadge[$complaint->priority] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ $priorityLabel[$complaint->priority] ?? $complaint->priority }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <a href="{{ route('sipeka.complaints.show', $complaint) }}"
                           class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium px-3 py-1.5 rounded-lg transition">
                            <i class="fas fa-eye"></i> Buka
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection
