@extends('layouts.app')

@section('title', 'Role & Hak Akses')
@section('page-title', 'Role & Hak Akses')
@section('page-subtitle', 'Kelola peran pengguna dan izin akses fitur SIPEKA')

@section('content')
@include('sipeka.admin._tabs')

<!-- Ringkasan -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
        <p class="text-xs text-blue-600 font-medium mb-1">Total Role</p>
        <p class="text-3xl font-bold text-blue-700">{{ $summary['total'] }}</p>
        <p class="text-xs text-blue-500 mt-1">Peran terdaftar</p>
    </div>
    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
        <p class="text-xs text-green-600 font-medium mb-1">Role Terpakai</p>
        <p class="text-3xl font-bold text-green-700">{{ $summary['with_users'] }}</p>
        <p class="text-xs text-green-500 mt-1">Memiliki pengguna</p>
    </div>
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
        <p class="text-xs text-yellow-600 font-medium mb-1">Total Pengguna</p>
        <p class="text-3xl font-bold text-yellow-700">{{ $summary['total_users'] }}</p>
        <p class="text-xs text-yellow-500 mt-1">Akun terkait</p>
    </div>
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-center">
        <p class="text-xs text-gray-600 font-medium mb-1">Jenis Hak Akses</p>
        <p class="text-3xl font-bold text-gray-700">{{ $summary['permissions'] }}</p>
        <p class="text-xs text-gray-500 mt-1">Izin tersedia</p>
    </div>
</div>

<!-- Filter & Search -->
<div class="bg-white rounded-xl shadow-sm p-5 mb-5">
    <form method="GET" action="{{ route('sipeka.admin.roles.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-600 mb-1">Cari Role</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nama role, slug, atau deskripsi...">
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-search"></i> Filter
        </button>
        <a href="{{ route('sipeka.admin.roles.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
            <i class="fas fa-times"></i> Reset
        </a>
    </form>
</div>

<!-- Action Bar -->
<div class="flex justify-between items-center mb-4">
    <p class="text-sm text-gray-500">Menampilkan {{ $roles->count() }} dari {{ $roles->total() }} role</p>
    <a href="{{ route('sipeka.admin.roles.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition">
        <i class="fas fa-plus"></i> Tambah Role
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Nama Role</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Slug</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Deskripsi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Hak Akses</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Jumlah User</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($roles as $role)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-medium {{ $role->slug === 'super-admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $role->name }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-mono text-xs text-blue-600 font-medium whitespace-nowrap">{{ $role->slug }}</td>
                    <td class="px-4 py-3 text-gray-600 text-xs max-w-xs">{{ $role->description ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @php $perms = $role->permissions ?? []; @endphp
                        @if(in_array('*', $perms))
                            <span class="inline-block whitespace-nowrap bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full text-xs font-medium">
                                Semua Akses (*)
                            </span>
                        @elseif(count($perms) > 0)
                            <div class="flex flex-wrap gap-1 max-w-md">
                                @foreach($perms as $perm)
                                <span class="inline-block whitespace-nowrap bg-gray-100 text-gray-700 px-2 py-0.5 rounded-full text-xs" title="{{ $perm }}">
                                    {{ $permissionLabels[$perm] ?? $perm }}
                                </span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-xs text-gray-400">Belum ada hak akses</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $role->users_count }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('sipeka.admin.roles.edit', $role) }}"
                               class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs hover:bg-yellow-200 transition font-medium">
                                <i class="fas fa-edit"></i> <span>Edit</span>
                            </a>
                            @if($role->slug !== 'super-admin')
                            <form action="{{ route('sipeka.admin.roles.destroy', $role) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus role {{ addslashes($role->name) }}?');" class="inline">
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
                    <td colspan="6" class="px-4 py-12 text-center text-gray-400">
                        <i class="fas fa-user-shield text-4xl mb-3 block"></i>
                        <p>Tidak ada role ditemukan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($roles->hasPages())
    <div class="px-4 py-3 border-t bg-gray-50">
        {{ $roles->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
