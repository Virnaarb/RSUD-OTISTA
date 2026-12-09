@extends('layouts.app')

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page-title', $isEdit ? 'Edit Pengguna: ' . $userRecord->name : 'Tambah Pengguna Baru')
@section('page-subtitle', 'Kelola informasi akun dan jabatan pengguna')

@section('content')
@include('sipeka.admin._tabs')

<form action="{{ $isEdit ? route('sipeka.admin.users.update', $userRecord) : route('sipeka.admin.users.store') }}" method="POST">
@csrf
@if($isEdit) @method('PUT') @endif

@if($errors->any())
<div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-5">
        {{-- Informasi Akun --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-user text-blue-600"></i> Informasi Akun
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $userRecord->name) }}" required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Contoh: dr. Budi Santoso">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $userRecord->email) }}" required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="nama@rsudotista.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $userRecord->username) }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="username">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                    <input type="text" name="nik" value="{{ old('nik', $userRecord->nik) }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Nomor Induk Pegawai / KTP">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Password @if(!$isEdit)<span class="text-red-500">*</span>@endif
                    </label>
                    <input type="password" name="password" {{ $isEdit ? '' : 'required' }}
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Konfirmasi Password @if(!$isEdit)<span class="text-red-500">*</span>@endif
                    </label>
                    <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }}
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Ulangi password">
                </div>
            </div>
        </div>

        {{-- Informasi Jabatan --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-id-badge text-blue-600"></i> Informasi Jabatan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Posisi / Jabatan</label>
                    <input type="text" name="position" value="{{ old('position', $userRecord->position) }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Contoh: Kepala Bagian Keuangan">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                    <input type="tel" name="phone" value="{{ old('phone', $userRecord->phone) }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="08xxxxxxxxxx">
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Penugasan & Simpan --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl shadow-sm p-5 sticky top-20">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-user-shield text-blue-600"></i> Role &amp; Unit Kerja
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role / Hak Akses <span class="text-red-500">*</span></label>
                    <select name="role_id" required
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">— Pilih Role —</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id', $userRecord->role_id) == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bagian / Bidang</label>
                    <select name="department_id"
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">— Tidak Ada / Semua —</option>
                        @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $userRecord->department_id) == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="flex items-center gap-2.5 p-3 rounded-lg border border-gray-200 hover:bg-blue-50 cursor-pointer transition">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $userRecord->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Akun Aktif (dapat login)</span>
                    </label>
                </div>
            </div>

            <div class="mt-5 space-y-2 border-t pt-4">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
                </button>
                <a href="{{ route('sipeka.admin.users.index') }}"
                   class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </div>
    </div>
</div>
</form>
@endsection
