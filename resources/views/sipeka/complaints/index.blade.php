@extends('layouts.app')

@section('title', 'Daftar Keluhan')
@section('page-title', 'Daftar Keluhan — Periode ' . $period)
@section('page-subtitle', 'Keluhan yang masuk pada tahun ' . $period)

@section('content')
@php $user = Auth::user(); @endphp

<!-- Kolom Ringkasan: Belum Selesai vs Sudah Selesai -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
        <p class="text-xs text-yellow-600 font-medium mb-1">📋 Belum Selesai</p>
        <p class="text-3xl font-bold text-yellow-700">{{ $statsCount['pending'] }}</p>
        <p class="text-xs text-yellow-500 mt-1">Menunggu & Diproses</p>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
        <p class="text-xs text-green-600 font-medium mb-1">✅ Sudah Selesai</p>
        <p class="text-3xl font-bold text-green-700">{{ $statsCount['resolved'] }}</p>
        <p class="text-xs text-green-500 mt-1">Terselesaikan</p>
    </div>
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
        <p class="text-xs text-blue-600 font-medium mb-1">📥 Hari Ini</p>
        <p class="text-3xl font-bold text-blue-700">{{ $statsCount['new_today'] }}</p>
        <p class="text-xs text-blue-500 mt-1">Keluhan masuk</p>
    </div>
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-600 font-medium mb-1">📊 Total {{ $period }}</p>
        <p class="text-3xl font-bold text-gray-700">{{ $statsCount['total'] }}</p>
        <p class="text-xs text-gray-500 mt-1">
            {{ $statsCount['total'] > 0 ? round(($statsCount['resolved'] / $statsCount['total']) * 100, 1) : 0 }}% selesai
        </p>
    </div>
</div>
<!-- Filter & Search -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-5">
    <form method="GET" action="{{ route('sipeka.complaints.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nama pelapor / no. keluhan...">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Sumber</label>
            <select name="source" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Sumber</option>
                @foreach(\App\Models\Complaint::sourceOptions() as $sourceValue => $sourceLabel)
                <option value="{{ $sourceValue }}" {{ request('source') == $sourceValue ? 'selected' : '' }}>{{ $sourceLabel }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
            <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Diproses</option>
                <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Selesai</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-search"></i> Filter
        </button>
        <a href="{{ route('sipeka.complaints.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-times"></i> Reset
        </a>
    </form>
</div>

<!-- Action Buttons -->
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">Menampilkan {{ $complaints->count() }} dari {{ $complaints->total() }} keluhan</p>
    <div class="flex gap-2">
        @if(Auth::user()->hasAnyPermission(['*', 'receive_complaints', 'view_all_complaints']))
        <a href="{{ route('sipeka.complaints.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-plus"></i> Input Keluhan
        </a>
        @endif
        @if(Auth::user()->hasAnyPermission(['*', 'view_all_complaints', 'view_reports']))
        <a href="{{ route('sipeka.reports.index') }}"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-chart-pie"></i> Laporan Keluhan
        </a>
        @endif
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No. Keluhan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Sumber</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pelapor</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jenis</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Keluhan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Ditugaskan ke</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($complaints as $complaint)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-mono text-xs text-blue-600 font-medium">{{ $complaint->complaint_number }}</td>
                    <td class="px-4 py-3">
                        @php
                            $sourceColors = ['google_review' => 'bg-green-100 text-green-700', 'instagram_dm' => 'bg-pink-100 text-pink-700', 'call_center' => 'bg-blue-100 text-blue-700'];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $sourceColors[$complaint->source] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ implode(', ', $complaint->source_labels) ?: 'Tidak diketahui' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ Str::limit($complaint->reporter_name, 25) }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ ucfirst($complaint->complaint_type) }}</td>
                    <td class="px-4 py-3 text-gray-600 max-w-xs">
                        <span title="{{ $complaint->complaint_description }}">{{ Str::limit($complaint->complaint_description, 60) }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs">
                        {{ Str::limit($complaint->assignedToDepartment->name ?? '-', 30) }}
                        @if($complaint->ccDepartments && $complaint->ccDepartments->isNotEmpty() && $user->department_id && $complaint->assignedToDepartment && $complaint->assignedToDepartment->id !== $user->department_id)
                        <span class="ml-1 px-1.5 py-0.5 bg-purple-100 text-purple-700 text-xs rounded font-bold">CC</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $statusColors = ['pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200', 'in_progress' => 'bg-blue-100 text-blue-700 border-blue-200', 'resolved' => 'bg-green-100 text-green-700 border-green-200', 'rejected' => 'bg-red-100 text-red-700 border-red-200'];
                        @endphp
                        @if(Auth::user()->hasAnyPermission(['*', 'view_all_complaints']))
                        <form action="{{ route('sipeka.complaints.quickstatus', $complaint) }}" method="POST" class="inline">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="text-xs px-2 py-1 rounded-lg border font-medium cursor-pointer {{ $statusColors[$complaint->status] ?? 'bg-gray-100 border-gray-200' }} focus:ring-1 focus:ring-blue-500 outline-none">
                                <option value="pending"     {{ $complaint->status=='pending'     ? 'selected':'' }}>⏳ Menunggu</option>
                                <option value="in_progress" {{ $complaint->status=='in_progress' ? 'selected':'' }}>🔄 Diproses</option>
                                <option value="resolved"    {{ $complaint->status=='resolved'    ? 'selected':'' }}>✅ Selesai</option>
                                <option value="rejected"    {{ $complaint->status=='rejected'    ? 'selected':'' }}>❌ Ditolak</option>
                            </select>
                        </form>
                        @else
                        @php
                            $statusBadgeColors = ['pending' => 'bg-yellow-100 text-yellow-700', 'in_progress' => 'bg-blue-100 text-blue-700', 'resolved' => 'bg-green-100 text-green-700', 'rejected' => 'bg-red-100 text-red-700'];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $statusBadgeColors[$complaint->status] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $complaint->status_label }}
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $complaint->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-1 flex-wrap">
                            <a href="{{ route('sipeka.complaints.show', $complaint) }}"
                               class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-600 rounded text-xs hover:bg-blue-200 transition font-medium">
                                <i class="fas fa-eye"></i> <span>Detail</span>
                            </a>
                            @if(Auth::user()->hasAnyPermission(['*', 'receive_complaints', 'view_all_complaints', 'manage_department_complaints']))
                            <a href="{{ route('sipeka.complaints.edit', $complaint) }}"
                               class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs hover:bg-yellow-200 transition font-medium">
                                <i class="fas fa-edit"></i> <span>Edit</span>
                            </a>
                            @endif
                            <a href="{{ route('complaint.pdf', $complaint) }}" target="_blank"
                               class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-600 rounded text-xs hover:bg-red-200 transition font-medium">
                                <i class="fas fa-file-pdf"></i> <span>PDF</span>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-3 block"></i>
                        <p>Tidak ada keluhan ditemukan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($complaints->hasPages())
    <div class="px-4 py-3 border-t bg-gray-50">
        {{ $complaints->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
