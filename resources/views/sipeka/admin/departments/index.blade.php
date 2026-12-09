@extends('layouts.app')

@section('title', 'Data Bidang / Unit')
@section('page-title', 'Data Bidang / Unit')
@section('page-subtitle', 'Kelola struktur Wakil Direktur, Bagian, dan Bidang RSUD')

@section('content')
@include('sipeka.admin._tabs')

<!-- Ringkasan -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
        <p class="text-xs text-blue-600 font-medium mb-1">Total Unit</p>
        <p class="text-3xl font-bold text-blue-700">{{ $summary['total'] }}</p>
        <p class="text-xs text-blue-500 mt-1">Bagian &amp; Bidang</p>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
        <p class="text-xs text-green-600 font-medium mb-1">Unit Aktif</p>
        <p class="text-3xl font-bold text-green-700">{{ $summary['active'] }}</p>
        <p class="text-xs text-green-500 mt-1">Dapat ditugaskan</p>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
        <p class="text-xs text-red-600 font-medium mb-1">Wakil Direktur</p>
        <p class="text-3xl font-bold text-red-700">{{ $summary['wakil_direktur'] }}</p>
        <p class="text-xs text-red-500 mt-1">Pimpinan Wadir</p>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
        <p class="text-xs text-yellow-600 font-medium mb-1">Bagian &amp; Bidang</p>
        <p class="text-3xl font-bold text-yellow-700">{{ $summary['bagian_bidang'] }}</p>
        <p class="text-xs text-yellow-500 mt-1">Unit pelaksana</p>
    </div>
</div>

<!-- Filter & Search -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-5">
    <form method="GET" action="{{ route('sipeka.admin.departments.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Kode, nama bagian/bidang, atau kepala...">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Level</label>
            <select name="level" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Level</option>
                <option value="wakil_direktur" {{ request('level') === 'wakil_direktur' ? 'selected' : '' }}>Wakil Direktur</option>
                <option value="bagian" {{ request('level') === 'bagian' ? 'selected' : '' }}>Bagian</option>
                <option value="bidang" {{ request('level') === 'bidang' ? 'selected' : '' }}>Bidang</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
            <select name="is_active" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Status</option>
                <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-search"></i> Filter
        </button>
        <a href="{{ route('sipeka.admin.departments.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-times"></i> Reset
        </a>
    </form>
</div>

<!-- Action Bar -->
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">Menampilkan {{ $departments->count() }} dari {{ $departments->total() }} bagian/bidang</p>
    <a href="{{ route('sipeka.admin.departments.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
        <i class="fas fa-plus"></i> Tambah Bagian / Bidang
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Kode</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Nama Bagian / Bidang</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Level</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Di Bawah</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Kepala</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Staff</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Aktif</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($departments as $dept)
                @php
                    $levelColors = [
                        'wakil_direktur' => 'bg-red-100 text-red-700',
                        'bagian'         => 'bg-yellow-100 text-yellow-700',
                        'bidang'         => 'bg-green-100 text-green-700',
                    ];
                    $levelLabels = [
                        'wakil_direktur' => 'Wakil Direktur',
                        'bagian'         => 'Bagian',
                        'bidang'         => 'Bidang',
                    ];
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-block whitespace-nowrap font-mono text-xs bg-blue-50 text-blue-700 px-2 py-1 rounded font-semibold">
                            {{ $dept->code }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-medium text-gray-800">{{ $dept->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-medium {{ $levelColors[$dept->level] ?? 'bg-gray-100 text-gray-700' }}">
                            {{ $levelLabels[$dept->level] ?? $dept->level }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $dept->parent->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-700 text-xs">
                        {{ $dept->head_name ?? '-' }}
                        @if($dept->head_title)
                        <span class="text-gray-400">, {{ $dept->head_title }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $dept->users_count }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        @if($dept->is_active)
                        <span class="inline-flex items-center gap-1 whitespace-nowrap px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                            <i class="fas fa-check-circle"></i> Aktif
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 whitespace-nowrap px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                            <i class="fas fa-times-circle"></i> Non-Aktif
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('sipeka.admin.departments.edit', $dept) }}"
                               class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs hover:bg-yellow-200 transition font-medium">
                                <i class="fas fa-edit"></i> <span>Edit</span>
                            </a>
                            <form action="{{ route('sipeka.admin.departments.destroy', $dept) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus {{ addslashes($dept->name) }}?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-600 rounded text-xs hover:bg-red-200 transition font-medium">
                                    <i class="fas fa-trash"></i> <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                        <i class="fas fa-building text-4xl mb-3 block"></i>
                        <p>Tidak ada bagian/bidang ditemukan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($departments->hasPages())
    <div class="px-4 py-3 border-t bg-gray-50">
        {{ $departments->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
