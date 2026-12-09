@extends('layouts.app')

@section('title', $isEdit ? 'Edit Bagian / Bidang' : 'Tambah Bagian / Bidang')
@section('page-title', $isEdit ? 'Edit Bagian / Bidang: ' . $department->name : 'Tambah Bagian / Bidang Baru')
@section('page-subtitle', 'Kelola informasi unit organisasi RSUD Oto Iskandar Di Nata')

@section('content')
@include('sipeka.admin._tabs')

<form action="{{ $isEdit ? route('sipeka.admin.departments.update', $department) : route('sipeka.admin.departments.store') }}" method="POST">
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
        {{-- Informasi Bagian / Bidang --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-building text-blue-600"></i> Informasi Bagian / Bidang
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Bagian / Bidang <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $department->name) }}" required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Contoh: Bidang Pelayanan Medik">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $department->code) }}" required
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none font-mono"
                           placeholder="Contoh: BAG-UK, BID-PM">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kepala</label>
                    <input type="text" name="head_name" value="{{ old('head_name', $department->head_name) }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Contoh: dr. Irwan Agusda">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gelar Kepala</label>
                    <input type="text" name="head_title" value="{{ old('head_title', $department->head_title) }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                           placeholder="Contoh: S.Kep, M.AP">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                              placeholder="Keterangan singkat tentang tugas/fungsi bagian atau bidang...">{{ old('description', $department->description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Hierarki & Simpan --}}
    <div class="space-y-5">
        <div class="bg-white rounded-xl shadow-sm p-5 sticky top-20">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-sitemap text-blue-600"></i> Hierarki &amp; Status
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Level <span class="text-red-500">*</span></label>
                    <select name="level" required
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">— Pilih Level —</option>
                        <option value="wakil_direktur" {{ old('level', $department->level) === 'wakil_direktur' ? 'selected' : '' }}>Wakil Direktur</option>
                        <option value="bagian" {{ old('level', $department->level) === 'bagian' ? 'selected' : '' }}>Bagian</option>
                        <option value="bidang" {{ old('level', $department->level) === 'bidang' ? 'selected' : '' }}>Bidang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Di Bawah (Parent)</label>
                    <select name="parent_id"
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">— Tidak Ada (Puncak / Independen) —</option>
                        @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $department->parent_id) == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="flex items-center gap-2.5 p-3 rounded-lg border border-gray-200 hover:bg-blue-50 cursor-pointer transition">
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $department->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Unit Aktif</span>
                    </label>
                </div>
            </div>

            <div class="mt-5 space-y-2 border-t pt-4">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bagian / Bidang' }}
                </button>
                <a href="{{ route('sipeka.admin.departments.index') }}"
                   class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </div>
    </div>
</div>
</form>
@endsection
