@extends('layouts.app')

@section('title', 'Edit Keluhan')
@section('page-title', 'Edit Keluhan')
@section('page-subtitle', $complaint->complaint_number)

@section('content')
@php
$petugasList = [
    'Tidak Spesifik', 'Dokter', 'Perawat', 'Bidan',
    'Analis/Petugas Lab', 'Farmasi', 'Radiologi', 'Petugas Gizi',
    'Petugas Administrasi Ruangan', 'Cleaning Service', 'Satpam',
    'Petugas Pendaftaran', 'Petugas Kasir', 'Petugas Parkir', 'Petugas Informasi/Humas',
];
$petugasMasalah = ['Sikap 5S', 'Pelayanan Kurang', 'Komunikasi Kurang', 'Terjadi Kelalaian'];

$fasilitasList = [
    'Toilet', 'Ruang Tunggu', 'Kamar Rawat', 'Mushola', 'Pintu Masuk',
    'Lift', 'Eskalator', 'Fasilitas Informasi', 'Tempat Duduk',
    'Fasilitas Penerangan', 'Tangga', 'Kios/Kantin',
    'Brankar dan/atau Kursi Roda', 'Fasilitas Parkiran',
];
$fasilitasMasalah = ['Kotor', 'Rusak/Tidak Berfungsi', 'Tidak Lengkap/Tidak Memadai', 'Membuat Tidak Nyaman', 'Tidak Spesifik'];

$sistemList = [
    'Waktu tunggu/pelayanan lama/menyangkut antrian',
    'BPJS/aplikasi MobileJKN',
    'Kurang informasi (jadwal dokter, waktu pelayanan, dll)',
    'Kekurangan Staff',
    'Faktor eksternal lainnya di luar kendali Rumah Sakit',
    'Ketersediaan Obat',
    'Permasalahan Jaringan',
    'Permasalahhan Prosedur Pelayanan',
    'Menyangkut Pendaftaran',
    'Menyangkut SOP / Aturan di Rumah Sakit',
];

$sumberList = [
    'direct'         => 'Direct / Komplain Langsung',
    'call_center'    => 'Call Center',
    'google_form'    => 'Formulir Google Form',
    'elapor'         => 'e-Lapor',
    'google_review'  => 'Google Review',
    'instagram_dm'   => 'DM Instagram',
    'mobile_jkn'     => 'Aplikasi Mobile JKN',
    'sosmed_comment' => 'Komentar di Post Sosmed',
    'kotak_saran'    => 'Kotak Saran',
    'lainnya'        => 'Lain-lain',
];

// Ambil nilai existing dari complaint (gunakan old() jika ada, fallback ke data complaint)
$curLaporanVia    = old('laporan_via',    $complaint->laporan_via    ?? []);
$curPetugasMatrix = old('petugas_matrix', $complaint->petugas_matrix ?? []);
$curFasilitasMatrix = old('fasilitas_matrix', $complaint->fasilitas_matrix ?? []);
$curSistemMasalah = old('sistem_masalah', $complaint->sistem_masalah ?? []);
@endphp

<form action="{{ route('sipeka.complaints.update.full', $complaint) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

@if($errors->any())
<div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
<div class="lg:col-span-2 space-y-5">

{{-- 1. DATA PELAPOR --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-user text-blue-600"></i> Data Pelapor
    </h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pelapor <span class="text-red-500">*</span></label>
            <input type="text" name="reporter_name"
                   value="{{ old('reporter_name', $complaint->reporter_name) }}" required
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. HP <span class="text-red-500">*</span></label>
            <input type="tel" name="reporter_phone"
                   value="{{ old('reporter_phone', $complaint->reporter_phone) }}" required
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Username / Handle Sosmed</label>
            <input type="text" name="reporter_username"
                   value="{{ old('reporter_username', $complaint->reporter_username) }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="@username">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Komplain</label>
            <input type="date" name="incident_date"
                   value="{{ old('incident_date', $complaint->incident_date ? $complaint->incident_date->format('Y-m-d') : '') }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
            <input type="text" name="reporter_nik"
                   value="{{ old('reporter_nik', $complaint->reporter_nik) }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
            <input type="text" name="reporter_address"
                   value="{{ old('reporter_address', $complaint->reporter_address) }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
    </div>
</div>

{{-- DATA PASIEN --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-user-injured text-blue-600"></i> Data Pasien
        <span class="text-xs font-normal text-gray-400">(opsional, isi jika berbeda dengan pelapor)</span>
    </h3>
    <p class="text-xs text-gray-400 mb-3 mt-2">Kosongkan jika pelapor adalah pasien itu sendiri.</p>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pasien</label>
            <input type="text" name="patient_name"
                   value="{{ old('patient_name', $complaint->patient_name) }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nama lengkap pasien">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. Rekam Medis</label>
            <input type="text" name="patient_medical_record"
                   value="{{ old('patient_medical_record', $complaint->patient_medical_record) }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nomor rekam medis">
        </div>
    </div>
</div>

{{-- 2. LAPORAN VIA --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-satellite-dish text-blue-600"></i> Laporan Via
        <span class="text-xs font-normal text-gray-400 ml-2">(bisa pilih lebih dari satu)</span>
    </h3>
    <div class="grid grid-cols-2 gap-2">
        @foreach($sumberList as $val => $label)
        <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-100 hover:bg-blue-50 cursor-pointer transition">
            <input type="checkbox" name="laporan_via[]" value="{{ $val }}"
                   class="w-4 h-4 text-blue-600 rounded border-gray-300"
                   {{ in_array($val, $curLaporanVia) ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">{{ $label }}</span>
        </label>
        @endforeach
        <input type="hidden" name="source" value="{{ $complaint->source }}" id="source_hidden">
    </div>
    <div class="mt-3">
        <label class="block text-xs font-medium text-gray-600 mb-1">Detail / Keterangan Sumber</label>
        <input type="text" name="source_details"
               value="{{ old('source_details', $complaint->source_details) }}"
               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
               placeholder="Link review / @username / nomor telepon / dll">
    </div>
</div>

{{-- 3. LOKASI & ISI KOMPLAIN --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-map-marker-alt text-blue-600"></i> Lokasi & Isi Komplain
    </h3>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Kejadian</label>
            @php $curLoc = old('complaint_location', $complaint->complaint_location); @endphp
            <select name="complaint_location"
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">-- Pilih Lokasi --</option>
                <option value="Tidak Spesifik" {{ $curLoc == 'Tidak Spesifik' ? 'selected' : '' }}>Tidak Spesifik</option>
                <optgroup label="── Klinik ──">
                    @foreach(['Klinik Anak','Klinik Bedah Anak','Klinik Bedah','Klinik Bedah Mulut','Klinik Bedah Saraf','Klinik Obgyn (Kandungan)','Klinik Gigi dan Mulut','Klinik Gigi Endodonsi','Klinik Gigi Prostodonsi','Klinik Gizi','Klinik Hemato Onkologi (Kemoterapi)','Klinik Jantung','Klinik Kardiologi Anak (Jantung Anak)','Klinik Kemuning','Klinik Kulit dan Kelamin','Klinik Mata','Klinik Orthopedi','Klinik Penyakit Dalam','Klinik Psikiatri','Klinik Saraf','Klinik THT','Klinik Eksekutif'] as $loc)
                    <option value="{{ $loc }}" {{ $curLoc == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="── Rawat Inap ──">
                    @foreach(['Rawat Inap Mawar','Rawat Inap Melati','Rawat Inap Kenanga','Rawat Inap Anyelir','Rawat Inap Dahlia','Rawat Inap Camelia','Rawat Inap Bougenville','Rawat Inap Lavender/Wijaya Kusuma','Rawat Inap Rosella','Rawat Inap Anggrek','Rawat Inap Flamboyan'] as $loc)
                    <option value="{{ $loc }}" {{ $curLoc == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="── Instalasi / Unit ──">
                    @foreach(['Ruang Intensif (ICU / NICU / PICU)','Instalasi Gawat Darurat (IGD)','PONEK IGD','Laboratorium','Lab. Patologi Anatomi','Ruang Hemodialisa','Ruang Operasi (OK)','Radiologi','Instalasi Farmasi'] as $loc)
                    <option value="{{ $loc }}" {{ $curLoc == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="── Pendaftaran / Umum ──">
                    @foreach(['Pendaftaran IGD','Pendaftaran Rawat Jalan','Tempat Pendaftaran Pasien Rawat Inap (TPPRI)','Lobby Utama/Pusat Informasi','Parkir','Masjid Al-Ikhlas RSUD Oto Iskandar Di Nata','Basement','Management (Lantai 4)'] as $loc)
                    <option value="{{ $loc }}" {{ $curLoc == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Keluhan <span class="text-red-500">*</span></label>
            @php $curType = old('complaint_type', $complaint->complaint_type); @endphp
            <select name="complaint_type" required
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Pilih jenis...</option>
                <option value="pelayanan"    {{ $curType == 'pelayanan'    ? 'selected' : '' }}>Pelayanan</option>
                <option value="fasilitas"    {{ $curType == 'fasilitas'    ? 'selected' : '' }}>Fasilitas</option>
                <option value="administrasi" {{ $curType == 'administrasi' ? 'selected' : '' }}>Administrasi</option>
                <option value="lainnya"      {{ $curType == 'lainnya'      ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Isi Komplain <span class="text-red-500">*</span></label>
            <div class="mb-1 p-2 bg-blue-50 border border-blue-200 rounded text-xs text-blue-700">
                📋 <strong>SOP:</strong> Tuliskan keluhan secara lengkap, jelas, dan sesuai fakta
            </div>
            <textarea name="complaint_description" rows="4" required
                      class="w-full px-3 py-2.5 border-2 border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none bg-blue-50">{{ old('complaint_description', $complaint->complaint_description) }}</textarea>
        </div>
    </div>
</div>

{{-- 4. BAGIAN PETUGAS (Matrix) --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-user-nurse text-orange-500"></i> Bagian Petugas
    </h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-orange-50">
                    <th class="text-left px-3 py-2 border border-orange-100 font-medium text-gray-700 w-40">Petugas</th>
                    @foreach($petugasMasalah as $m)
                    <th class="text-center px-2 py-2 border border-orange-100 font-medium text-gray-700 text-xs">{{ $m }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($petugasList as $p)
                <tr class="hover:bg-orange-50 transition">
                    <td class="px-3 py-2 border border-gray-100 text-gray-700 font-medium text-xs">{{ $p }}</td>
                    @foreach($petugasMasalah as $m)
                    <td class="text-center px-2 py-2 border border-gray-100">
                        @php $checked = isset($curPetugasMatrix[$p]) && in_array($m, (array)$curPetugasMatrix[$p]); @endphp
                        <input type="checkbox"
                               name="petugas_matrix[{{ $p }}][]"
                               value="{{ $m }}"
                               class="w-4 h-4 text-orange-600 border-gray-300 rounded"
                               {{ $checked ? 'checked' : '' }}>
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- 5. BAGIAN FASILITAS (Matrix) --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-building text-green-600"></i> Bagian Fasilitas
    </h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-green-50">
                    <th class="text-left px-3 py-2 border border-green-100 font-medium text-gray-700 w-40">Fasilitas</th>
                    @foreach($fasilitasMasalah as $m)
                    <th class="text-center px-2 py-2 border border-green-100 font-medium text-gray-700 text-xs">{{ $m }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($fasilitasList as $f)
                <tr class="hover:bg-green-50 transition">
                    <td class="px-3 py-2 border border-gray-100 text-gray-700 font-medium text-xs">{{ $f }}</td>
                    @foreach($fasilitasMasalah as $m)
                    <td class="text-center px-2 py-2 border border-gray-100">
                        @php $checked = isset($curFasilitasMatrix[$f]) && in_array($m, (array)$curFasilitasMatrix[$f]); @endphp
                        <input type="checkbox"
                               name="fasilitas_matrix[{{ $f }}][]"
                               value="{{ $m }}"
                               class="w-4 h-4 text-green-600 border-gray-300 rounded"
                               {{ $checked ? 'checked' : '' }}>
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- 6. PERMASALAHAN SISTEM --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-cogs text-purple-600"></i> Permasalahan Sistem dan Lainnya
    </h3>
    <div class="grid grid-cols-1 gap-2">
        @foreach($sistemList as $s)
        <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-100 hover:bg-purple-50 cursor-pointer transition">
            <input type="checkbox" name="sistem_masalah[]" value="{{ $s }}"
                   class="w-4 h-4 text-purple-600 rounded border-gray-300"
                   {{ in_array($s, $curSistemMasalah) ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">{{ $s }}</span>
        </label>
        @endforeach
        <div class="flex items-center gap-2 p-2 rounded-lg border border-gray-100">
            <input type="checkbox" name="sistem_masalah[]" value="__lainnya__"
                   class="w-4 h-4 text-purple-600 rounded border-gray-300"
                   {{ in_array('__lainnya__', $curSistemMasalah) ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">Yang lain:</span>
            <input type="text" name="sistem_masalah_lainnya"
                   value="{{ old('sistem_masalah_lainnya', $complaint->sistem_masalah_lainnya) }}"
                   class="flex-1 px-2 py-1 border-b border-gray-400 text-sm focus:outline-none focus:border-purple-500"
                   placeholder="Tuliskan...">
        </div>
    </div>
</div>

</div>{{-- end col-span-2 --}}

{{-- KANAN: Penugasan & Status --}}
<div class="space-y-5">
    <div class="bg-white rounded-xl shadow-sm p-5 sticky top-20">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
            <i class="fas fa-tasks text-blue-600"></i> Penugasan & Status
        </h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ditugaskan ke Bagian/Bidang</label>
                <select name="assigned_to_department_id"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Pilih bagian/bidang...</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}"
                        {{ old('assigned_to_department_id', $complaint->assigned_to_department_id) == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                @php $curStatus = old('status', $complaint->status); @endphp
                <select name="status"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="pending"     {{ $curStatus == 'pending'     ? 'selected' : '' }}>Menunggu</option>
                    <option value="in_progress" {{ $curStatus == 'in_progress' ? 'selected' : '' }}>Diproses</option>
                    <option value="resolved"    {{ $curStatus == 'resolved'    ? 'selected' : '' }}>Selesai</option>
                    <option value="rejected"    {{ $curStatus == 'rejected'    ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                @php $curPriority = old('priority', $complaint->priority); @endphp
                <select name="priority"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="low"    {{ $curPriority == 'low'    ? 'selected' : '' }}>Rendah</option>
                    <option value="medium" {{ $curPriority == 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="high"   {{ $curPriority == 'high'   ? 'selected' : '' }}>Tinggi</option>
                    <option value="urgent" {{ $curPriority == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Internal</label>
                <textarea name="internal_notes" rows="3"
                          class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none">{{ old('internal_notes', $complaint->internal_notes) }}</textarea>
            </div>
        </div>

        <div class="mt-5 space-y-2 border-t pt-4">
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('sipeka.complaints.show', $complaint) }}"
               class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </div>
</div>

</div>{{-- end grid --}}
</form>
@endsection
