@extends('layouts.app')

@section('title', 'Panduan Penggunaan SIPEKA')
@section('page-title', 'Panduan Penggunaan SIPEKA')
@section('page-subtitle', 'Sistem Pelaporan Keluhan Pelanggan — RSUD Oto Iskandar Di Nata')

@section('content')

@php $user = Auth::user(); @endphp

<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-book-open text-blue-700 text-2xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold">Panduan Penggunaan SIPEKA</h1>
                <p class="text-blue-200 mt-1">Sistem Pelaporan Keluhan Pelanggan — RSUD Oto Iskandar Di Nata</p>
            </div>
        </div>
    </div>

    <!-- Tentang SIPEKA -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-3 flex items-center gap-2">
            <i class="fas fa-info-circle text-blue-600"></i> Tentang SIPEKA
        </h2>
        <p class="text-gray-600 text-sm leading-relaxed">
            SIPEKA (Sistem Pelaporan Keluhan Pelanggan) adalah aplikasi pengelolaan pengaduan pasien dan pengunjung
            RSUD Oto Iskandar Di Nata. Aplikasi ini memungkinkan petugas Humas untuk menginput, meneruskan, dan
            memantau keluhan, serta memudahkan setiap bidang/bagian untuk memberikan tindak lanjut.
        </p>
    </div>

    <!-- Deskripsi Role -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-users text-blue-600"></i> Peran Pengguna
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border border-blue-200 rounded-lg p-4 bg-blue-50">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-user-shield text-blue-600"></i>
                    <span class="font-semibold text-blue-800 text-sm">Admin</span>
                </div>
                <ul class="text-xs text-gray-600 space-y-1 list-disc list-inside">
                    <li>Akses penuh ke semua fitur</li>
                    <li>Kelola pengguna, role, dan bagian</li>
                    <li>Lihat semua laporan & statistik</li>
                    <li>Panel administrasi Filament</li>
                </ul>
            </div>
            <div class="border border-green-200 rounded-lg p-4 bg-green-50">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-headset text-green-600"></i>
                    <span class="font-semibold text-green-800 text-sm">Humas / Petugas Input</span>
                </div>
                <ul class="text-xs text-gray-600 space-y-1 list-disc list-inside">
                    <li>Input keluhan baru</li>
                    <li>Tugaskan keluhan ke bagian</li>
                    <li>Set CC ke bagian lain</li>
                    <li>Quick update status</li>
                    <li>Lihat semua keluhan</li>
                </ul>
            </div>
            <div class="border border-orange-200 rounded-lg p-4 bg-orange-50">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fas fa-building text-orange-600"></i>
                    <span class="font-semibold text-orange-800 text-sm">Petugas Bidang</span>
                </div>
                <ul class="text-xs text-gray-600 space-y-1 list-disc list-inside">
                    <li>Lihat keluhan yang ditugaskan</li>
                    <li>Lihat keluhan CC ke bagian</li>
                    <li>Input tindak lanjut</li>
                    <li>Upload dokumentasi</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Cara Penggunaan: Humas/Admin -->
    @if($user->hasAnyPermission(['*', 'receive_complaints', 'view_all_complaints']))
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-tasks text-green-600"></i> Panduan: Admin & Humas
        </h2>
        <div class="space-y-5">

            <div>
                <h3 class="font-semibold text-gray-700 mb-2 text-sm flex items-center gap-2">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                    Input Keluhan Baru
                </h3>
                <ol class="text-sm text-gray-600 space-y-1 ml-8 list-decimal">
                    <li>Klik menu <strong>Input Keluhan</strong> di sidebar kiri</li>
                    <li>Isi data pelapor: nama, no. HP, username sosmed (jika ada)</li>
                    <li>Pilih <strong>Laporan Via</strong> — bisa lebih dari satu sumber</li>
                    <li>Pilih lokasi, jenis keluhan, dan tulis isi keluhan secara lengkap</li>
                    <li>Centang bagian Petugas dan/atau Fasilitas yang terkait (opsional)</li>
                    <li>Di kolom kanan, pilih <strong>Bagian/Bidang</strong> yang ditugaskan</li>
                    <li>Klik <strong>Simpan Keluhan</strong></li>
                </ol>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-2 text-sm flex items-center gap-2">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                    Menugaskan & CC Keluhan
                </h3>
                <ol class="text-sm text-gray-600 space-y-1 ml-8 list-decimal">
                    <li>Buka detail keluhan, lalu di panel kanan klik <strong>Update & Assign</strong></li>
                    <li>Pilih bagian utama di dropdown <strong>Ditugaskan ke Bagian/Bidang</strong></li>
                    <li>Untuk meneruskan ke beberapa bagian sekaligus, pilih di dropdown <strong>CC ke Bagian Lain</strong></li>
                    <li>Tahan <kbd class="px-1.5 py-0.5 bg-gray-200 rounded text-xs font-mono">Ctrl</kbd> (atau <kbd class="px-1.5 py-0.5 bg-gray-200 rounded text-xs font-mono">Cmd</kbd> di Mac) untuk memilih lebih dari satu</li>
                    <li>Klik <strong>Simpan</strong></li>
                </ol>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-2 text-sm flex items-center gap-2">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                    Quick Update Status
                </h3>
                <ol class="text-sm text-gray-600 space-y-1 ml-8 list-decimal">
                    <li>Di halaman <strong>Daftar Keluhan</strong>, kolom Status menampilkan dropdown langsung</li>
                    <li>Pilih status baru dari dropdown — perubahan tersimpan otomatis</li>
                    <li>Riwayat perubahan status tercatat otomatis di detail keluhan</li>
                </ol>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-2 text-sm flex items-center gap-2">
                    <span class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">4</span>
                    Ekspor Dokumen
                </h3>
                <ol class="text-sm text-gray-600 space-y-1 ml-8 list-decimal">
                    <li>Buka detail keluhan</li>
                    <li>Klik <strong>Lembar Komplain</strong> untuk cetak formulir pengaduan</li>
                    <li>Klik <strong>Lembar Tindak Lanjut</strong> untuk cetak form tindak lanjut</li>
                    <li>Di daftar keluhan, klik tombol <strong>PDF</strong> di kolom Aksi</li>
                </ol>
            </div>

        </div>
    </div>
    @endif

    <!-- Cara Penggunaan: Bidang -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-clipboard-check text-orange-600"></i> Panduan: Petugas Bidang
        </h2>
        <div class="space-y-5">

            <div>
                <h3 class="font-semibold text-gray-700 mb-2 text-sm flex items-center gap-2">
                    <span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                    Melihat Keluhan yang Ditugaskan
                </h3>
                <ol class="text-sm text-gray-600 space-y-1 ml-8 list-decimal">
                    <li>Klik menu <strong>Daftar Keluhan</strong> di sidebar</li>
                    <li>Hanya keluhan yang ditugaskan ke bagian Anda yang tampil</li>
                    <li>Keluhan yang di-CC ke bagian Anda ditandai badge <span class="px-1.5 py-0.5 bg-purple-100 text-purple-700 text-xs rounded font-bold">CC</span></li>
                    <li>Gunakan filter Status atau Tanggal untuk mempersempit pencarian</li>
                </ol>
            </div>

            <div>
                <h3 class="font-semibold text-gray-700 mb-2 text-sm flex items-center gap-2">
                    <span class="w-6 h-6 bg-orange-500 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                    Mengisi Tindak Lanjut
                </h3>
                <ol class="text-sm text-gray-600 space-y-1 ml-8 list-decimal">
                    <li>Buka detail keluhan dengan klik <strong>Detail</strong></li>
                    <li>Scroll ke bagian <strong>Lembar Tindak Lanjut</strong></li>
                    <li>Isi <strong>Hasil Tindak Lanjut</strong> — wajib diisi sesuai SOP</li>
                    <li>Isi <strong>Hasil Perbaikan</strong> jika ada</li>
                    <li>Upload foto/dokumen bukti di bagian <strong>Hasil Dokumentasi</strong></li>
                    <li>Pilih <strong>Status Penanganan</strong>: Sedang Diproses atau Selesai</li>
                    <li>Klik <strong>Kirim Tindak Lanjut</strong></li>
                </ol>
                <div class="ml-8 mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-xs text-yellow-800">
                    <i class="fas fa-lightbulb text-yellow-600 mr-1"></i>
                    Jika Status Penanganan dipilih <strong>Selesai</strong>, keluhan otomatis berubah status menjadi <strong>Selesai</strong>.
                </div>
            </div>

        </div>
    </div>

    <!-- Tabel Status -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-traffic-light text-blue-600"></i> Deskripsi Status Keluhan
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Arti</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Tindakan Selanjutnya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">⏳ Menunggu</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Keluhan baru diterima, belum ada tindak lanjut</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Humas menugaskan ke bidang yang bersangkutan</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">🔄 Diproses</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Bidang sedang menangani keluhan</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Bidang mengisi tindak lanjut dan mengunggah dokumentasi</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">✅ Selesai</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Keluhan telah diselesaikan</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Arsip dan cetak lembar dokumen jika perlu</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">❌ Ditolak</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Keluhan tidak dapat diproses / di luar cakupan</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Catat alasan penolakan di catatan internal</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabel Tombol/Ikon -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-mouse-pointer text-blue-600"></i> Panduan Tombol & Ikon
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b">
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Tombol</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Fungsi</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-600">Tersedia untuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-600 rounded text-xs font-medium">
                                <i class="fas fa-eye"></i> Detail
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Membuka halaman detail keluhan</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Semua pengguna</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-600 rounded text-xs font-medium">
                                <i class="fas fa-edit"></i> Edit
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Mengedit data keluhan secara lengkap</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Admin, Humas, Bidang</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-600 rounded text-xs font-medium">
                                <i class="fas fa-file-pdf"></i> PDF
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Download lembar komplain dalam format PDF</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Semua pengguna</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-orange-100 text-orange-700 rounded text-xs font-medium">
                                <i class="fas fa-file-alt"></i> Lembar Tindak Lanjut
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Download lembar tindak lanjut dalam format PDF</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Semua pengguna</td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">
                                <i class="fas fa-paper-plane"></i> Kirim Tindak Lanjut
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Menyimpan tindak lanjut baru pada keluhan</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Admin, Humas, Bidang</td>
                    </tr>
                    @if($user->hasAnyPermission(['*', 'view_all_complaints']))
                    <tr>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded text-xs font-medium border border-yellow-200">
                                ⏳ Status ▾
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">Dropdown di daftar keluhan — ubah status langsung tanpa masuk ke detail</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">Admin, Humas</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tips -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
        <h2 class="text-lg font-bold text-blue-800 mb-3 flex items-center gap-2">
            <i class="fas fa-lightbulb text-yellow-500"></i> Tips Penggunaan
        </h2>
        <ul class="text-sm text-blue-700 space-y-2">
            <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                Gunakan fitur <strong>Filter</strong> di halaman Daftar Keluhan untuk mempercepat pencarian berdasarkan tanggal, status, atau sumber.
            </li>
            <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                Ikon <i class="fas fa-bell"></i> di pojok kanan atas menampilkan notifikasi keluhan dengan status <strong>Menunggu</strong>.
            </li>
            <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                Setiap perubahan status keluhan dicatat otomatis di <strong>Riwayat Status</strong> pada halaman detail.
            </li>
            <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                Keluhan yang di-CC ke bagian Anda ditandai dengan badge ungu <span class="px-1.5 py-0.5 bg-purple-100 text-purple-700 text-xs rounded font-bold">CC</span> di daftar keluhan.
            </li>
            <li class="flex items-start gap-2">
                <i class="fas fa-check-circle text-green-500 mt-0.5 flex-shrink-0"></i>
                Dashboard langsung menampilkan periode aktif. Gunakan tautan <strong>Ganti Periode</strong> di dashboard jika ingin melihat tahun lain.
            </li>
        </ul>
    </div>

    <!-- Footer info -->
    <div class="text-center text-xs text-gray-400 pb-4">
        SIPEKA — RSUD Oto Iskandar Di Nata &middot; Versi {{ date('Y') }}
    </div>

</div>

@endsection
