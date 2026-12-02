@extends('layouts.app')

@section('title', 'Detail Keluhan')
@section('page-title', 'Detail Keluhan')
@section('page-subtitle', $complaint->complaint_number)

@section('content')

@php
    $user = Auth::user();
    $isHumas = $user->hasAnyPermission(['*', 'view_all_complaints', 'receive_complaints']);
    $isBidang = $user->hasPermission('view_department_complaints') || $user->hasPermission('manage_department_complaints');
    $statusColors = ['pending' => 'bg-yellow-100 text-yellow-700', 'in_progress' => 'bg-blue-100 text-blue-700', 'resolved' => 'bg-green-100 text-green-700', 'rejected' => 'bg-red-100 text-red-700'];
@endphp

<!-- Header Aksi -->
<div class="flex items-center justify-between mb-5">
    <a href="{{ route('sipeka.complaints.index') }}"
       class="flex items-center gap-2 text-gray-500 hover:text-gray-700 transition text-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <div class="flex gap-2">
        <a href="{{ route('complaint.pdf', $complaint) }}" target="_blank"
           class="bg-red-600 hover:bg-red-700 text-white text-sm px-4 py-2 rounded-lg flex items-center gap-2 transition">
            <i class="fas fa-file-pdf"></i> Lembar Komplain
        </a>
        <a href="{{ route('complaint.followup.pdf', $complaint) }}" target="_blank"
           class="bg-orange-600 hover:bg-orange-700 text-white text-sm px-4 py-2 rounded-lg flex items-center gap-2 transition">
            <i class="fas fa-file-alt"></i> Lembar Tindak Lanjut
        </a>
    </div>
</div>

{{-- STATUS TIMELINE --}}
@php
    $steps = [
        [
            'label'  => 'Diinput',
            'icon'   => 'fas fa-plus-circle',
            'active' => true,
            'info'   => ($complaint->creator->name ?? 'Humas') . ' • ' . $complaint->created_at->format('d/m/Y H:i'),
        ],
        [
            'label'  => 'Diteruskan',
            'icon'   => 'fas fa-share',
            'active' => $complaint->assigned_to_department_id !== null,
            'info'   => $complaint->assignedToDepartment->name ?? null,
        ],
        [
            'label'  => 'Menunggu Tanggapan',
            'icon'   => 'fas fa-clock',
            'active' => $complaint->assigned_to_department_id !== null && $complaint->responses->count() === 0,
            'info'   => ($complaint->assigned_to_department_id !== null && $complaint->responses->count() === 0)
                        ? 'Menunggu respons dari ' . ($complaint->assignedToDepartment->name ?? '-')
                        : null,
        ],
        [
            'label'  => 'Tanggapan Masuk',
            'icon'   => 'fas fa-reply',
            'active' => $complaint->responses->count() > 0,
            'info'   => $complaint->responses->count() > 0
                        ? ($complaint->responses->first()->user->name ?? '-') . ' • ' . $complaint->responses->first()->created_at->format('d/m/Y')
                        : null,
        ],
        [
            'label'  => 'Selesai',
            'icon'   => 'fas fa-check-circle',
            'active' => $complaint->status === 'resolved',
            'info'   => $complaint->resolved_at
                        ? 'Diselesaikan ' . $complaint->resolved_at->format('d/m/Y H:i')
                        : null,
        ],
    ];
    $isRejected = $complaint->status === 'rejected';
    $lastActiveIndex = -1;
    foreach ($steps as $i => $step) {
        if ($step['active']) $lastActiveIndex = $i;
    }
@endphp

<div class="bg-white rounded-xl shadow-sm p-5 mb-5 overflow-x-auto">
    <h3 class="font-semibold text-gray-700 text-sm mb-4 flex items-center gap-2">
        <i class="fas fa-stream text-blue-600"></i> Alur Pengelolaan Keluhan
    </h3>
    <div class="flex items-start min-w-max">
        @foreach($steps as $index => $step)
        @php
            $isLastActive = ($index === $lastActiveIndex);
            $circleClass  = $isRejected && $isLastActive
                ? 'bg-red-100 border-red-500 text-red-600'
                : ($step['active'] ? 'bg-blue-600 border-blue-600 text-white' : 'bg-gray-100 border-gray-300 text-gray-400');
            $labelClass   = $isRejected && $isLastActive
                ? 'text-red-600'
                : ($step['active'] ? 'text-blue-700' : 'text-gray-400');
            $lineClass    = $step['active'] ? 'bg-blue-400' : 'bg-gray-200';
        @endphp
        <div class="flex flex-col items-center" style="min-width: 130px;">
            <div class="flex items-center w-full">
                @if($index > 0)
                <div class="flex-1 h-0.5 {{ $lineClass }}"></div>
                @endif
                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 border-2 {{ $circleClass }}">
                    <i class="{{ $step['icon'] }} text-sm"></i>
                </div>
                @if($index < count($steps) - 1)
                <div class="flex-1 h-0.5 {{ isset($steps[$index+1]) && $steps[$index+1]['active'] ? 'bg-blue-400' : 'bg-gray-200' }}"></div>
                @endif
            </div>
            <div class="text-center mt-2 px-1">
                <p class="text-xs font-semibold {{ $labelClass }}">{{ $step['label'] }}</p>
                @if($isRejected && $isLastActive)
                <p class="text-xs text-red-500 font-bold mt-0.5">DITOLAK</p>
                @elseif($step['active'] && $step['info'])
                <p class="text-xs text-gray-500 mt-0.5 leading-tight">{{ $step['info'] }}</p>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <!-- KIRI: Detail Keluhan -->
    <div class="lg:col-span-2 space-y-5">

        <!-- LEMBAR KOMPLAIN -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <!-- Header seperti kop surat -->
            <div class="bg-blue-800 text-white p-4 flex items-center gap-4">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-hospital text-blue-800 text-xl"></i>
                </div>
                <div>
                    <div class="text-xs font-medium text-blue-200">PEMERINTAH KABUPATEN BANDUNG</div>
                    <div class="font-bold">RUMAH SAKIT UMUM DAERAH OTO ISKANDAR DI NATA</div>
                    <div class="text-xs text-blue-200">Formulir Pengaduan / Keluhan</div>
                </div>
                <div class="ml-auto text-right">
                    <div class="text-xs text-blue-200">No. Laporan</div>
                    <div class="font-mono font-bold">{{ $complaint->complaint_number }}</div>
                    <div class="text-xs text-blue-200">{{ $complaint->created_at->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="p-5">
                <!-- Info sumber -->
                <div class="flex items-center gap-3 mb-4 p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500 text-sm">Sumber:</span>
                    @php
                        $sourceColors = ['google_review' => 'bg-green-100 text-green-700', 'instagram_dm' => 'bg-pink-100 text-pink-700', 'call_center' => 'bg-blue-100 text-blue-700'];
                        $sourceLabels = ['google_review' => '⭐ Google Review', 'instagram_dm' => '📸 Instagram DM', 'call_center' => '📞 Call Center'];
                    @endphp
                    <span class="px-3 py-1 rounded-full text-sm font-medium {{ $sourceColors[$complaint->source] ?? 'bg-gray-100' }}">
                        {{ $sourceLabels[$complaint->source] ?? $complaint->source }}
                    </span>
                    @if($complaint->source_details)
                    <span class="text-sm text-gray-500 italic">{{ $complaint->source_details }}</span>
                    @endif
                    <span class="ml-auto px-3 py-1 rounded-full text-sm font-medium {{ $statusColors[$complaint->status] ?? 'bg-gray-100' }}">
                        {{ $complaint->status_label }}
                    </span>
                </div>

                <!-- Data Pelapor -->
                <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide border-b pb-2">Data Pelapor</h4>
                <div class="grid grid-cols-2 gap-3 text-sm mb-4">
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-28 flex-shrink-0">Nama Pelapor</span>
                        <span class="text-gray-800 font-medium">: {{ $complaint->reporter_name }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-28 flex-shrink-0">No. HP</span>
                        <span class="text-gray-800 font-medium">: {{ $complaint->reporter_phone ?? '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-28 flex-shrink-0">Tanggal Lahir</span>
                        <span class="text-gray-800 font-medium">: {{ $complaint->reporter_birth_date ? $complaint->reporter_birth_date->format('d/m/Y') : '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-28 flex-shrink-0">Username</span>
                        <span class="text-gray-800 font-medium">: {{ $complaint->reporter_username ?? '-' }}</span>
                    </div>
                    @if($complaint->patient_name)
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-28 flex-shrink-0">Nama Pasien</span>
                        <span class="text-gray-800 font-medium">: {{ $complaint->patient_name }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-gray-500 w-28 flex-shrink-0">No. RM</span>
                        <span class="text-gray-800 font-medium">: {{ $complaint->patient_medical_record ?? '-' }}</span>
                    </div>
                    @endif
                </div>

                <!-- Isi Keluhan -->
                <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide border-b pb-2">Deskripsi Keluhan / Saran / Masukan</h4>
                <div class="bg-blue-50 border-2 border-blue-300 rounded-lg p-4 text-sm text-gray-800 min-h-24 mb-4">
                    {{ $complaint->complaint_description }}
                </div>

                <!-- Profesi -->
                @if($complaint->profesi && count($complaint->profesi) > 0)
                <div class="mb-4">
                    <h4 class="font-semibold text-gray-700 mb-2 text-sm uppercase tracking-wide border-b pb-2">Profesi / Petugas Terkait</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($complaint->profesi as $p)
                        <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-medium rounded-full border border-orange-200">
                            {{ $p }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="grid grid-cols-3 gap-3 text-sm">
                    <div>
                        <span class="text-gray-500">Jenis Keluhan</span>
                        <div class="font-medium mt-1">{{ ucfirst($complaint->complaint_type) }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Lokasi</span>
                        <div class="font-medium mt-1">{{ $complaint->complaint_location ?? '-' }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">Tanggal Kejadian</span>
                        <div class="font-medium mt-1">{{ $complaint->incident_date ? $complaint->incident_date->format('d/m/Y') : '-' }}</div>
                    </div>
                </div>

                <!-- Ditugaskan ke -->
                @if($complaint->assignedToDepartment)
                <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm">
                    <span class="text-blue-600 font-medium">📤 Diteruskan ke:</span>
                    <span class="text-blue-800 font-semibold ml-2">{{ $complaint->assignedToDepartment->name }}</span>
                </div>
                @endif

                <!-- Tanda tangan -->
                <div class="mt-5 grid grid-cols-2 gap-4 text-sm border-t pt-4">
                    <div class="text-center">
                        <div class="text-gray-500 mb-8">PELAPOR,</div>
                        <div class="border-b border-gray-400 mb-1"></div>
                        <div class="text-gray-600">{{ $complaint->reporter_name }}</div>
                    </div>
                    <div class="text-center">
                        <div class="text-gray-500 mb-8">PETUGAS YANG MENERIMA,</div>
                        <div class="border-b border-gray-400 mb-1"></div>
                        <div class="text-gray-600">{{ $complaint->creator->name ?? Auth::user()->name }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LEMBAR TINDAK LANJUT (hanya untuk bidang/bagian) -->
        @if($isBidang || $isHumas)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="bg-green-700 text-white p-4 flex items-center gap-4">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-tasks text-green-700"></i>
                </div>
                <div>
                    <div class="font-bold">LEMBAR TINDAK LANJUT</div>
                    <div class="text-xs text-green-200">{{ $user->department->name ?? 'Semua Bidang' }}</div>
                </div>
                <div class="ml-auto text-xs text-green-200">No: {{ $complaint->complaint_number }}</div>
            </div>

            <div class="p-5">
                <!-- Riwayat Tindak Lanjut -->
                @if($complaint->responses->count() > 0)
                <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide border-b pb-2">
                    Riwayat Tindak Lanjut
                </h4>
                <div class="space-y-3 mb-5">
                    @foreach($complaint->responses as $response)
                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <div class="bg-gray-50 px-4 py-2 flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-700">
                                {{ $response->user->name ?? '-' }}
                                <span class="text-xs text-gray-400 ml-2">({{ $response->user->department->name ?? '-' }})</span>
                            </span>
                            <span class="text-xs text-gray-400">{{ $response->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="p-4 grid grid-cols-2 gap-3 text-sm">
                            @if($response->response_text)
                            <div class="col-span-2">
                                <span class="text-gray-500 text-xs">Keterangan:</span>
                                <p class="text-gray-800 mt-1">{{ $response->response_text }}</p>
                            </div>
                            @endif
                            @if($response->followup_action)
                            <div class="col-span-2">
                                <span class="text-gray-500 text-xs">Tindak Lanjut yang Dilakukan:</span>
                                <p class="text-gray-800 mt-1 bg-blue-50 p-2 rounded">{{ $response->followup_action }}</p>
                            </div>
                            @endif
                            @if($response->followup_result)
                            <div class="col-span-2">
                                <span class="text-gray-500 text-xs">Hasil Perbaikan:</span>
                                <p class="text-gray-800 mt-1 bg-green-50 p-2 rounded">{{ $response->followup_result }}</p>
                            </div>
                            @endif

                            {{-- Foto/Dokumentasi --}}
                            @if($response->documentation_files && count($response->documentation_files) > 0)
                            <div class="col-span-2">
                                <span class="text-gray-500 text-xs flex items-center gap-1 mb-2">
                                    <i class="fas fa-camera text-orange-500"></i> Bukti Dokumentasi:
                                </span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($response->documentation_files as $doc)
                                    @php
                                        $path = $doc['path'] ?? $doc;
                                        $name = $doc['original_name'] ?? basename($path);
                                        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                                        $url = asset('storage/' . $path);
                                    @endphp
                                    @if($isImage)
                                    <a href="{{ $url }}" target="_blank" class="block">
                                        <img src="{{ $url }}" alt="{{ $name }}"
                                             class="w-24 h-24 object-cover rounded-lg border-2 border-orange-200 hover:border-orange-500 transition shadow-sm">
                                    </a>
                                    @else
                                    <a href="{{ $url }}" target="_blank"
                                       class="flex items-center gap-2 px-3 py-2 bg-orange-50 border border-orange-200 rounded-lg text-xs text-orange-700 hover:bg-orange-100 transition">
                                        <i class="fas fa-file-alt"></i>
                                        {{ $name }}
                                    </a>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            <div>
                                <span class="text-gray-500 text-xs">Yang Menindaklanjuti:</span>
                                <p class="font-medium text-gray-800">{{ $response->followup_by ?? $response->user->name }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 text-xs">Tanggal:</span>
                                <p class="font-medium text-gray-800">{{ $response->followup_date ? $response->followup_date->format('d/m/Y') : $response->created_at->format('d/m/Y') }}</p>
                            </div>
                            @if($response->followup_status)
                            <div>
                                <span class="text-gray-500 text-xs">Status:</span>
                                @php
                                    $fColors = ['belum' => 'bg-red-100 text-red-700', 'proses' => 'bg-yellow-100 text-yellow-700', 'selesai' => 'bg-green-100 text-green-700'];
                                    $fLabels = ['belum' => 'Belum Ditangani', 'proses' => 'Sedang Diproses', 'selesai' => 'Selesai'];
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $fColors[$response->followup_status] ?? '' }}">
                                    {{ $fLabels[$response->followup_status] ?? '-' }}
                                </span>
                            </div>
                            @endif
                        </div>
                        <!-- Tanda tangan -->
                        <div class="px-4 pb-4 border-t border-gray-100 pt-3 flex justify-end">
                            <div class="text-center text-xs">
                                <div class="text-gray-400 mb-5">Yang Menindaklanjuti,</div>
                                <div class="border-b border-gray-400 w-32 mb-1"></div>
                                <div class="text-gray-600">{{ $response->followup_by ?? $response->user->name }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- FORM TINDAK LANJUT BARU -->
                <h4 class="font-semibold text-gray-700 mb-3 text-sm uppercase tracking-wide border-b pb-2">
                    <i class="fas fa-plus-circle text-green-600 mr-1"></i>
                    Isi Tindak Lanjut
                </h4>

                <form action="{{ route('sipeka.complaints.respond', $complaint) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="response_type" value="status_update">

                    <div class="space-y-4">
                        @if($isHumas)
                        {{-- FORM LENGKAP UNTUK HUMAS --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Hasil Tindak Lanjut dan Perbaikan yang Dilakukan oleh Bidang
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="mb-1 p-2 bg-green-50 border border-green-200 rounded text-xs text-green-700">
                                📋 <strong>SOP:</strong> Tuliskan tindak lanjut sesuai SOP yang berlaku
                            </div>
                            <textarea name="followup_action" rows="3" required
                                      class="w-full px-3 py-2.5 border-2 border-green-300 bg-green-50 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none resize-none"
                                      placeholder="Tuliskan tindak lanjut yang sudah dilakukan..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Perbaikan / Keterangan Tambahan</label>
                            <textarea name="followup_result" rows="3"
                                      class="w-full px-3 py-2.5 border-2 border-blue-200 bg-blue-50 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                                      placeholder="Hasil perbaikan yang telah dilakukan..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Komentar / Catatan</label>
                            <textarea name="response_text" rows="2"
                                      class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none resize-none"
                                      placeholder="Komentar tambahan (opsional)..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-camera text-orange-500 mr-1"></i> Hasil Dokumentasi (Foto/File)
                            </label>
                            <input type="file" name="documentation_files[]" multiple accept="image/*,.pdf,.doc,.docx"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none bg-orange-50 border-orange-200">
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF, DOC (Max 5MB per file)</p>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Yang Menindaklanjuti</label>
                                <input type="text" name="followup_by" value="{{ Auth::user()->name }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Tindak Lanjut</label>
                                <input type="date" name="followup_date" value="{{ date('Y-m-d') }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Penanganan</label>
                                <select name="followup_status"
                                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
                                    <option value="proses">Sedang Diproses</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="belum">Belum Ditangani</option>
                                </select>
                            </div>
                        </div>

                        @else
                        {{-- FORM SIMPEL UNTUK KEPALA BIDANG --}}
                        <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-700">
                            <i class="fas fa-info-circle mr-1"></i>
                            Keluhan ini ditugaskan ke <strong>{{ $user->department->name ?? 'bidang Anda' }}</strong>.
                            Silakan isi tanggapan dan tindak lanjut yang telah dilakukan.
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tanggapan / Balasan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="response_text" rows="4" required
                                      class="w-full px-3 py-2.5 border-2 border-blue-300 bg-blue-50 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none"
                                      placeholder="Tuliskan tanggapan atau balasan atas keluhan ini..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Tindak Lanjut yang Dilakukan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="followup_action" rows="3" required
                                      class="w-full px-3 py-2.5 border-2 border-green-300 bg-green-50 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none resize-none"
                                      placeholder="Tuliskan tindak lanjut yang sudah dilakukan..."></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fas fa-camera text-orange-500 mr-1"></i> Bukti Dokumentasi (Foto/File)
                            </label>
                            <input type="file" name="documentation_files[]" multiple accept="image/*,.pdf,.doc,.docx"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none bg-orange-50 border-orange-200">
                            <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, PDF, DOC (Max 5MB per file)</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Tindak Lanjut</label>
                                <input type="date" name="followup_date" value="{{ date('Y-m-d') }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Penanganan</label>
                                <select name="followup_status"
                                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none">
                                    <option value="proses">Sedang Diproses</option>
                                    <option value="selesai">✅ Selesai</option>
                                    <option value="belum">Belum Ditangani</option>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="followup_by" value="{{ Auth::user()->name }}">
                        @endif

                        <button type="submit"
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                            <i class="fas fa-paper-plane"></i> Kirim Tindak Lanjut
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

    <!-- KANAN: Status & Update -->
    <div class="space-y-5">
        <!-- Status Card -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-info-circle text-blue-600"></i> Status Keluhan
            </h3>
            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500">Status</span>
                    <span class="px-3 py-1 rounded-full font-medium text-sm {{ $statusColors[$complaint->status] ?? 'bg-gray-100' }}">
                        {{ $complaint->status_label }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-500">Prioritas</span>
                    <span class="font-medium">{{ $complaint->priority_label }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Ditugaskan ke:</span>
                    <p class="font-semibold text-gray-800 mt-1">{{ $complaint->assignedToDepartment->name ?? 'Belum ditugaskan' }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Diinput oleh:</span>
                    <p class="font-medium text-gray-800 mt-1">{{ $complaint->creator->name ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-gray-500">Tanggal Input:</span>
                    <p class="font-medium text-gray-800 mt-1">{{ $complaint->created_at->format('d F Y H:i') }}</p>
                </div>
                @if($complaint->resolved_at)
                <div>
                    <span class="text-gray-500">Selesai:</span>
                    <p class="font-medium text-green-600 mt-1">{{ $complaint->resolved_at->format('d F Y H:i') }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Riwayat Status -->
        @if($complaint->statusHistories && $complaint->statusHistories->count() > 0)
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2 border-b pb-2 text-sm">
                <i class="fas fa-history text-gray-500"></i> Riwayat Status
            </h3>
            <div class="space-y-2">
                @php
                    $statusLabels = ['pending' => 'Menunggu', 'in_progress' => 'Diproses', 'resolved' => 'Selesai', 'rejected' => 'Ditolak'];
                    $statusBadge  = ['pending' => 'bg-yellow-100 text-yellow-700', 'in_progress' => 'bg-blue-100 text-blue-700', 'resolved' => 'bg-green-100 text-green-700', 'rejected' => 'bg-red-100 text-red-700'];
                @endphp
                @foreach($complaint->statusHistories as $history)
                <div class="flex items-start gap-2 text-xs">
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-400 mt-1.5 flex-shrink-0"></div>
                    <div>
                        <span class="font-medium">{{ $history->user->name ?? 'System' }}</span>
                        <span class="text-gray-400 mx-1">ubah</span>
                        <span class="px-1.5 py-0.5 rounded text-xs {{ $statusBadge[$history->old_status] ?? 'bg-gray-100' }}">
                            {{ $statusLabels[$history->old_status] ?? $history->old_status }}
                        </span>
                        <i class="fas fa-arrow-right text-gray-300 mx-1"></i>
                        <span class="px-1.5 py-0.5 rounded text-xs {{ $statusBadge[$history->new_status] ?? 'bg-gray-100' }}">
                            {{ $statusLabels[$history->new_status] ?? $history->new_status }}
                        </span>
                        <div class="text-gray-400 mt-0.5">{{ $history->changed_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Download Dokumen (untuk Kepala Bidang) -->
        @if($isBidang && !$isHumas)
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-download text-green-600"></i> Download Dokumen
            </h3>
            <p class="text-xs text-gray-500 mb-3">Unduh sebagai bukti tindak lanjut bidang Anda.</p>
            <div class="space-y-2">
                <a href="{{ route('complaint.pdf', $complaint) }}" target="_blank"
                   class="w-full flex items-center gap-3 px-4 py-3 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg text-sm text-red-700 font-medium transition">
                    <i class="fas fa-file-pdf text-red-500 text-lg"></i>
                    <div>
                        <div class="font-semibold">Lembar Komplain (PDF)</div>
                        <div class="text-xs text-red-400">Data keluhan lengkap</div>
                    </div>
                </a>
                <a href="{{ route('complaint.followup.pdf', $complaint) }}" target="_blank"
                   class="w-full flex items-center gap-3 px-4 py-3 bg-orange-50 hover:bg-orange-100 border border-orange-200 rounded-lg text-sm text-orange-700 font-medium transition">
                    <i class="fas fa-file-alt text-orange-500 text-lg"></i>
                    <div>
                        <div class="font-semibold">Lembar Tindak Lanjut (PDF)</div>
                        <div class="text-xs text-orange-400">Bukti penanganan bidang</div>
                    </div>
                </a>
            </div>
        </div>
        @endif

        <!-- Update Status (Humas / Admin saja) -->
        @if($isHumas)
        <div class="bg-white rounded-xl shadow-sm p-5">            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2 border-b pb-3">
                <i class="fas fa-edit text-blue-600"></i> Update & Assign
            </h3>
            <form action="{{ route('sipeka.complaints.update', $complaint) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ditugaskan ke Bagian/Bidang</label>
                        <select name="assigned_to_department_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">-- Pilih Bagian/Bidang --</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ $complaint->assigned_to_department_id == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-2">
                            <i class="fas fa-copy text-blue-400 mr-1"></i> CC ke Bagian Lain (opsional)
                        </label>
                        <div class="border border-gray-200 rounded-lg divide-y divide-gray-100 max-h-44 overflow-y-auto">
                            @foreach($departments as $dept)
                            <label class="flex items-center gap-2.5 px-3 py-2 hover:bg-blue-50 cursor-pointer transition-colors">
                                <input type="checkbox"
                                       name="cc_department_ids[]"
                                       value="{{ $dept->id }}"
                                       {{ ($complaint->ccDepartments && $complaint->ccDepartments->contains('id', $dept->id)) ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                                <span class="text-sm text-gray-700">{{ $dept->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="pending"     {{ $complaint->status == 'pending'     ? 'selected' : '' }}>Menunggu</option>
                            <option value="in_progress" {{ $complaint->status == 'in_progress' ? 'selected' : '' }}>Diproses</option>
                            <option value="resolved"    {{ $complaint->status == 'resolved'    ? 'selected' : '' }}>Selesai</option>
                            <option value="rejected"    {{ $complaint->status == 'rejected'    ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Prioritas</label>
                        <select name="priority"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="low"    {{ $complaint->priority == 'low'    ? 'selected' : '' }}>Rendah</option>
                            <option value="medium" {{ $complaint->priority == 'medium' ? 'selected' : '' }}>Sedang</option>
                            <option value="high"   {{ $complaint->priority == 'high'   ? 'selected' : '' }}>Tinggi</option>
                            <option value="urgent" {{ $complaint->priority == 'urgent' ? 'selected' : '' }}>Mendesak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Catatan Internal</label>
                        <textarea name="internal_notes" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none">{{ $complaint->internal_notes }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Download -->
        <div class="bg-white rounded-xl shadow-sm p-5 space-y-2">
            <h3 class="font-semibold text-gray-800 mb-3 text-sm border-b pb-2">
                <i class="fas fa-download text-gray-500 mr-1"></i> Download Dokumen
            </h3>
            <a href="{{ route('complaint.pdf', $complaint) }}" target="_blank"
               class="w-full bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-sm font-medium py-2.5 px-4 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-file-pdf"></i> Lembar Komplain (PDF)
            </a>
            <a href="{{ route('complaint.followup.pdf', $complaint) }}" target="_blank"
               class="w-full bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200 text-sm font-medium py-2.5 px-4 rounded-lg transition flex items-center gap-2">
                <i class="fas fa-file-alt"></i> Lembar Tindak Lanjut (PDF)
            </a>
        </div>
    </div>
</div>
@endsection
