@extends('layouts.app')

@section('title', $isEdit ? 'Edit Role' : 'Tambah Role')
@section('page-title', $isEdit ? 'Edit Role: ' . $role->name : 'Tambah Role Baru')
@section('page-subtitle', 'Atur nama role dan daftar hak akses fitur SIPEKA')

@section('content')
@include('sipeka.admin._tabs')

<form action="{{ $isEdit ? route('sipeka.admin.roles.update', $role) : route('sipeka.admin.roles.store') }}" method="POST">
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
        {{-- Informasi Role --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-user-shield text-blue-600"></i> Informasi Role
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Role <span class="text-red-500">*</span></label>
                    <input type="text" id="roleNameInput" name="name" value="{{ old('name', $role->name) }}" required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Contoh: Kepala Bagian">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
                    <input type="text" id="roleSlugInput" name="slug" value="{{ old('slug', $role->slug) }}" required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono"
                           placeholder="Contoh: kepala-bagian">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2"
                              class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                              placeholder="Deskripsi peran dan tanggung jawab...">{{ old('description', $role->description) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Permissions / Hak Akses --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-key text-blue-600"></i> Permissions / Hak Akses
            </h3>
            @php
                $selectedPermissions = old('permissions', $role->permissions ?? []);
                if (!is_array($selectedPermissions)) {
                    $selectedPermissions = [];
                }
            @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($availablePermissions as $permKey => $permLabel)
                <label class="flex items-start gap-2.5 p-3 rounded-lg border border-gray-200 hover:bg-blue-50 cursor-pointer transition">
                    <input type="checkbox" name="permissions[]" value="{{ $permKey }}"
                           {{ in_array($permKey, $selectedPermissions) ? 'checked' : '' }}
                           class="mt-0.5 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <div>
                        <div class="text-sm font-medium text-gray-800">{{ $permLabel }}</div>
                        <div class="text-xs text-gray-400 font-mono">{{ $permKey }}</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Simpan --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl shadow-sm p-5 sticky top-20">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-paper-plane text-blue-600"></i> Simpan Role
            </h3>
            <p class="text-xs text-gray-500 mb-4">
                Pastikan slug unik dan hak akses sesuai dengan peran pengguna di SIPEKA.
            </p>
            <div class="space-y-2 border-t pt-4">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Role' }}
                </button>
                <a href="{{ route('sipeka.admin.roles.index') }}"
                   class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </div>
    </div>
</div>
</form>

@if(!$isEdit)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('roleNameInput');
    const slugInput = document.getElementById('roleSlugInput');
    let slugEditedManually = slugInput.value.length > 0;

    slugInput.addEventListener('input', function () {
        slugEditedManually = this.value.length > 0;
    });

    nameInput.addEventListener('input', function () {
        if (slugEditedManually) return;
        slugInput.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    });
});
</script>
@endpush
@endif
@endsection
