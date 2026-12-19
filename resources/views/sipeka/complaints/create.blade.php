@extends('layouts.app')

@section('title', 'Input Keluhan')
@section('page-title', 'Input Keluhan Baru — Periode ' . ($period ?? date('Y')))
@section('page-subtitle', 'Rekapitulasi Pengaduan RSUD Oto Iskandar Di Nata')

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

$oldPetugasMatrix  = old('petugas_matrix', []);
$oldFasilitasMatrix = old('fasilitas_matrix', []);
$oldSistemMasalah  = old('sistem_masalah', []);
@endphp

<form action="{{ route('sipeka.complaints.store') }}" method="POST" enctype="multipart/form-data">
@csrf

@if($errors->any())
<div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
    <ul class="list-disc list-inside space-y-1">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
<div class="lg:col-span-2 space-y-5">

{{-- ═══ 1. DATA PELAPOR ═══ --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-user text-blue-600"></i> Data Pelapor
    </h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama yang memberikan pengaduan <span class="text-red-500">*</span></label>
            <input type="text" name="reporter_name" value="{{ old('reporter_name') }}" required
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nama lengkap pelapor">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. HP <span class="text-red-500">*</span></label>
            <input type="tel" name="reporter_phone" value="{{ old('reporter_phone') }}" required
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="08xxxxxxxxxx">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Username / Handle Sosmed</label>
            <input type="text" name="reporter_username" value="{{ old('reporter_username') }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="@username">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Komplain <span class="text-red-500">*</span></label>
            <input type="date" name="incident_date" value="{{ old('incident_date', date('Y-m-d')) }}" required
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">NIK / No. Identitas</label>
            <input type="text" name="reporter_nik" value="{{ old('reporter_nik') }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nomor KTP / identitas">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
            <input type="date" name="reporter_birth_date" value="{{ old('reporter_birth_date') }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div class="col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
            <input type="text" name="reporter_address" value="{{ old('reporter_address') }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Alamat lengkap pelapor">
        </div>
    </div>
</div>

{{-- ═══ DATA PASIEN (opsional) ═══ --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-user-injured text-blue-600"></i> Data Pasien
        <span class="text-xs font-normal text-gray-400">(opsional, isi jika berbeda dengan pelapor)</span>
    </h3>
    <p class="text-xs text-gray-400 mb-3 mt-2">Kosongkan jika pelapor adalah pasien itu sendiri.</p>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pasien</label>
            <input type="text" name="patient_name" value="{{ old('patient_name') }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nama lengkap pasien">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. Rekam Medis</label>
            <input type="text" name="patient_medical_record" value="{{ old('patient_medical_record') }}"
                   class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                   placeholder="Nomor rekam medis">
        </div>
    </div>
</div>

{{-- ═══ 2. LAPORAN VIA (Checkbox) ═══ --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-satellite-dish text-blue-600"></i>
        Laporan Via <span class="text-red-500 ml-1">*</span>
        <span class="text-xs font-normal text-gray-400 ml-2">(bisa pilih lebih dari satu)</span>
    </h3>
    <div class="grid grid-cols-2 gap-2">
        @foreach($sumberList as $val => $label)
        <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-100 hover:bg-blue-50 cursor-pointer transition">
            <input type="checkbox" name="laporan_via[]" value="{{ $val }}"
                   class="w-4 h-4 text-blue-600 rounded border-gray-300"
                   {{ in_array($val, old('laporan_via', [])) ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">{{ $label }}</span>
        </label>
        @endforeach
        {{-- Also keep single source for backward compat --}}
        <input type="hidden" name="source" value="direct" id="source_hidden">
    </div>
    <div class="mt-3">
        <label class="block text-xs font-medium text-gray-600 mb-1">Detail / Keterangan Sumber</label>
        <input type="text" name="source_details" value="{{ old('source_details') }}"
               class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none"
               placeholder="Link review / @username / nomor telepon / dll">
    </div>
</div>

{{-- ═══ 3. LOKASI & ISI KOMPLAIN ═══ --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-map-marker-alt text-blue-600"></i> Lokasi & Isi Komplain
    </h3>
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Lokasi Kejadian
                <span class="text-xs font-normal text-gray-400">(bila tidak spesifik, biarkan kosong)</span>
            </label>
            <select name="complaint_location"
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">-- Pilih Lokasi --</option>
                <option value="Tidak Spesifik" {{ old('complaint_location') == 'Tidak Spesifik' ? 'selected' : '' }}>Tidak Spesifik</option>
                <optgroup label="── Klinik ──">
                    @foreach(['Klinik Anak','Klinik Bedah Anak','Klinik Bedah','Klinik Bedah Mulut','Klinik Bedah Saraf','Klinik Obgyn (Kandungan)','Klinik Gigi dan Mulut','Klinik Gigi Endodonsi','Klinik Gigi Prostodonsi','Klinik Gizi','Klinik Hemato Onkologi (Kemoterapi)','Klinik Jantung','Klinik Kardiologi Anak (Jantung Anak)','Klinik Kemuning','Klinik Kulit dan Kelamin','Klinik Mata','Klinik Orthopedi','Klinik Penyakit Dalam','Klinik Psikiatri','Klinik Saraf','Klinik THT','Klinik Eksekutif'] as $loc)
                    <option value="{{ $loc }}" {{ old('complaint_location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="── Rawat Inap ──">
                    @foreach(['Rawat Inap Mawar','Rawat Inap Melati','Rawat Inap Kenanga','Rawat Inap Anyelir','Rawat Inap Dahlia','Rawat Inap Camelia','Rawat Inap Bougenville','Rawat Inap Lavender/Wijaya Kusuma','Rawat Inap Rosella','Rawat Inap Anggrek','Rawat Inap Flamboyan'] as $loc)
                    <option value="{{ $loc }}" {{ old('complaint_location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="── Instalasi / Unit ──">
                    @foreach(['Ruang Intensif (ICU / NICU / PICU)','Instalasi Gawat Darurat (IGD)','PONEK IGD','Laboratorium','Lab. Patologi Anatomi','Ruang Hemodialisa','Ruang Operasi (OK)','Radiologi','Instalasi Farmasi'] as $loc)
                    <option value="{{ $loc }}" {{ old('complaint_location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
                <optgroup label="── Pendaftaran / Umum ──">
                    @foreach(['Pendaftaran IGD','Pendaftaran Rawat Jalan','Tempat Pendaftaran Pasien Rawat Inap (TPPRI)','Lobby Utama/Pusat Informasi','Parkir','Masjid Al-Ikhlas RSUD Oto Iskandar Di Nata','Basement','Management (Lantai 4)'] as $loc)
                    <option value="{{ $loc }}" {{ old('complaint_location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                    @endforeach
                </optgroup>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Keluhan <span class="text-red-500">*</span></label>
            <select name="complaint_type" required
                    class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Pilih jenis...</option>
                <option value="pelayanan"    {{ old('complaint_type') == 'pelayanan'    ? 'selected' : '' }}>Pelayanan</option>
                <option value="fasilitas"    {{ old('complaint_type') == 'fasilitas'    ? 'selected' : '' }}>Fasilitas</option>
                <option value="administrasi" {{ old('complaint_type') == 'administrasi' ? 'selected' : '' }}>Administrasi</option>
                <option value="lainnya"      {{ old('complaint_type') == 'lainnya'      ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Isi Komplain <span class="text-red-500">*</span>
            </label>
            <div class="mb-1 p-2 bg-blue-50 border border-blue-200 rounded text-xs text-blue-700">
                📋 <strong>SOP:</strong> Tuliskan keluhan secara lengkap, jelas, dan sesuai fakta yang dilaporkan
            </div>
            <textarea name="complaint_description" rows="4" required
                      class="w-full px-3 py-2.5 border-2 border-blue-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none bg-blue-50"
                      placeholder="Tuliskan isi keluhan secara lengkap dan detail...">{{ old('complaint_description') }}</textarea>
        </div>
    </div>
</div>

{{-- ═══ 4. BAGIAN PETUGAS (Matrix) ═══ --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-user-nurse text-orange-500"></i> Bagian Petugas
        <span class="text-xs font-normal text-gray-400">(centang yang sesuai)</span>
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
                        @php
                            $checked = isset($oldPetugasMatrix[$p]) && in_array($m, (array)$oldPetugasMatrix[$p]);
                        @endphp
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

{{-- ═══ 5. BAGIAN FASILITAS (Matrix) ═══ --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-building text-green-600"></i> Bagian Fasilitas
        <span class="text-xs font-normal text-gray-400">(centang yang sesuai)</span>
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
                        @php
                            $checked = isset($oldFasilitasMatrix[$f]) && in_array($m, (array)$oldFasilitasMatrix[$f]);
                        @endphp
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

{{-- ═══ 6. PERMASALAHAN SISTEM & LAINNYA ═══ --}}
<div class="bg-white rounded-xl shadow-sm p-5">
    <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
        <i class="fas fa-cogs text-purple-600"></i> Permasalahan Sistem dan Lainnya
    </h3>
    <div class="grid grid-cols-1 gap-2">
        @foreach($sistemList as $s)
        <label class="flex items-center gap-2 p-2 rounded-lg border border-gray-100 hover:bg-purple-50 cursor-pointer transition">
            <input type="checkbox" name="sistem_masalah[]" value="{{ $s }}"
                   class="w-4 h-4 text-purple-600 rounded border-gray-300"
                   {{ in_array($s, $oldSistemMasalah) ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">{{ $s }}</span>
        </label>
        @endforeach
        <div class="flex items-center gap-2 p-2 rounded-lg border border-gray-100">
            <input type="checkbox" name="sistem_masalah[]" value="__lainnya__"
                   class="w-4 h-4 text-purple-600 rounded border-gray-300" id="cb_lainnya"
                   {{ in_array('__lainnya__', $oldSistemMasalah) ? 'checked' : '' }}>
            <span class="text-sm text-gray-700">Yang lain:</span>
            <input type="text" name="sistem_masalah_lainnya" value="{{ old('sistem_masalah_lainnya') }}"
                   class="flex-1 px-2 py-1 border-b border-gray-400 text-sm focus:outline-none focus:border-purple-500"
                   placeholder="Tuliskan...">
        </div>
    </div>
</div>

</div>{{-- end col-span-2 --}}

{{-- ═══ KOLOM KANAN: Penugasan ═══ --}}
<div class="space-y-5">
    <div class="bg-white rounded-xl shadow-sm p-5 sticky top-20">
        <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
            <i class="fas fa-paper-plane text-blue-600"></i> Penugasan
        </h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ditugaskan ke Bagian/Bidang</label>
                <select name="assigned_to_department_id"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">Pilih bagian/bidang...</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ old('assigned_to_department_id') == $dept->id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prioritas</label>
                <select name="priority"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Rendah</option>
                    <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Sedang</option>
                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Tinggi</option>
                    <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Internal</label>
                <textarea name="internal_notes" rows="3"
                          class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                          placeholder="Catatan internal...">{{ old('internal_notes') }}</textarea>
            </div>
        </div>

        <div class="mt-5 space-y-2 border-t pt-4">
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                <i class="fas fa-save"></i> Simpan Keluhan
            </button>
            <a href="{{ route('sipeka.complaints.index') }}"
               class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </div>
</div>

</div>{{-- end grid --}}
</form>

<script>
// Auto-set source from checkboxes
document.querySelectorAll('input[name="laporan_via[]"]').forEach(cb => {
    cb.addEventListener('change', function() {
        const checked = document.querySelectorAll('input[name="laporan_via[]"]:checked');
        if (checked.length > 0) {
            document.getElementById('source_hidden').value = checked[0].value;
        }
    });
});
</script>
@endsection
