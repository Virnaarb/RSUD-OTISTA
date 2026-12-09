@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun pengguna, role, dan penugasan bagian/bidang')

@section('content')
@include('sipeka.admin._tabs')

<!-- Ringkasan -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
        <p class="text-xs text-blue-600 font-medium mb-1">Total Pengguna</p>
        <p class="text-3xl font-bold text-blue-700">{{ $summary['total'] }}</p>
        <p class="text-xs text-blue-500 mt-1">Akun terdaftar</p>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
        <p class="text-xs text-green-600 font-medium mb-1">Pengguna Aktif</p>
        <p class="text-3xl font-bold text-green-700">{{ $summary['active'] }}</p>
        <p class="text-xs text-green-500 mt-1">Dapat login</p>
    </div>
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
        <p class="text-xs text-red-600 font-medium mb-1">Non-Aktif</p>
        <p class="text-3xl font-bold text-red-700">{{ $summary['inactive'] }}</p>
        <p class="text-xs text-red-500 mt-1">Akses diblokir</p>
    </div>
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-600 font-medium mb-1">Bidang / Role</p>
        <p class="text-3xl font-bold text-gray-700">{{ $summary['departments'] }} / {{ $summary['roles'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Unit &amp; Hak akses</p>
    </div>
</div>

<!-- Filter & Search -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-5">
    <form method="GET" action="{{ route('sipeka.admin.users.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nama, email, username, NIK, jabatan...">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Role</label>
            <select name="role_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                <option value="{{ $role->id }}" {{ request('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600 mb-1">Bagian / Bidang</label>
            <select name="department_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Semua Bagian/Bidang</option>
                @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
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
        <a href="{{ route('sipeka.admin.users.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-times"></i> Reset
        </a>
    </form>
</div>

<!-- Action Bar -->
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">Menampilkan {{ $users->count() }} dari {{ $users->total() }} pengguna</p>
    <a href="{{ route('sipeka.admin.users.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
        <i class="fas fa-plus"></i> Tambah Pengguna
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Email / Username</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Role</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Bagian / Bidang</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Jabatan</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Aktif</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-800">{{ $item->name }}</div>
                        @if($item->nik)
                        <div class="text-xs text-gray-400">NIK: {{ $item->nik }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="text-gray-700">{{ $item->email }}</div>
                        @if($item->username)
                        <div class="text-xs text-gray-400 font-mono">{{ '@' . $item->username }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        @if($item->role)
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-medium {{ $item->role->slug === 'super-admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $item->role->name }}
                        </span>
                        @else
                        <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs">
                        {{ $item->department->name ?? '-' }}
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs">
                        {{ $item->position ?? '-' }}
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        @if($item->is_active)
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
                            <a href="{{ route('sipeka.admin.users.edit', $item) }}"
                               class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs hover:bg-yellow-200 transition font-medium">
                                <i class="fas fa-edit"></i> <span>Edit</span>
                            </a>
                            @if($item->id !== Auth::id())
                            <form action="{{ route('sipeka.admin.users.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus pengguna {{ addslashes($item->name) }}?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-600 rounded text-xs hover:bg-red-200 transition font-medium">
                                    <i class="fas fa-trash"></i> <span>Hapus</span>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                        <i class="fas fa-users text-4xl mb-3 block"></i>
                        <p>Tidak ada pengguna ditemukan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="px-4 py-3 border-t bg-gray-50">
        {{ $users->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
