@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard SIPEKA ' . $period)
@section('page-subtitle', 'Periode ' . $period . ' • ' . Auth::user()->name)

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')

@php $user = Auth::user(); @endphp

<style>
@media print {
    /* Sembunyikan sidebar, header, navbar, tombol */
    .no-print, nav, header, form, button, a.no-print { display: none !important; }
    /* Print header info */
    .print-header { display: block !important; }
    body { font-size: 11px; }
    .card-hover { box-shadow: none !important; border: 1px solid #e5e7eb !important; }
    canvas { max-height: 200px !important; }
}
.print-header { display: none; }
</style>

{{-- Print Header (hanya muncul saat cetak) --}}
<div class="print-header mb-4 text-center border-b pb-3">
    <div style="font-size:13px; font-weight:bold; color:#1e3a5f;">RUMAH SAKIT UMUM DAERAH OTO ISKANDAR DI NATA</div>
    <div style="font-size:11px; color:#555;">Rekapitulasi Dashboard SIPEKA — Periode {{ $period }}</div>
    <div style="font-size:10px; color:#888;">Dicetak: {{ now()->format('d F Y H:i') }} oleh {{ Auth::user()->name }}</div>
</div>

{{-- Tombol Cetak: buka PDF A4 di tab baru (lihat dulu, lalu simpan/cetak) --}}
<div class="flex justify-end mb-4 no-print">
    <a href="{{ route('sipeka.dashboard.print') }}" target="_blank" rel="noopener"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition">
        <i class="fas fa-print"></i> Cetak Dashboard
    </a>
</div>

{{-- Notifikasi keluhan baru hari ini --}}
@if($newComplaints > 0)
<div class="mb-5 bg-yellow-50 border-l-4 border-yellow-500 rounded-xl p-4 flex items-center gap-3 shadow-sm">
    <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center flex-shrink-0">
        <i class="fas fa-bell text-white"></i>
    </div>
    <div class="flex-1">
        <p class="font-semibold text-yellow-800">
            🔔 Ada <strong>{{ $newComplaints }} keluhan baru</strong> masuk hari ini yang belum ditangani!
        </p>
        <p class="text-sm text-yellow-600">Segera tindaklanjuti keluhan yang masuk.</p>
    </div>
    <a href="{{ route('sipeka.complaints.index') }}?status=pending"
       class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition flex-shrink-0">
        Lihat Sekarang
    </a>
</div>
@endif

{{-- 4 Kartu Statistik Utama --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Total Keluhan --}}
    <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-blue-500 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Total Keluhan</p>
                <p class="text-3xl font-bold text-blue-600">{{ $stats['total'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Periode {{ $period }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-inbox text-blue-600 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('sipeka.complaints.index') }}" class="text-xs text-blue-500 hover:underline mt-2 block no-print">Lihat semua →</a>
    </div>

    {{-- Belum Diteruskan --}}
    <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-orange-400 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Belum Diteruskan</p>
                <p class="text-3xl font-bold text-orange-500">{{ $stats['not_forwarded'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Belum ke bidang</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-share text-orange-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('sipeka.complaints.index') }}?status=pending" class="text-xs text-orange-500 hover:underline mt-2 block no-print">Tangani →</a>
    </div>

    {{-- Menunggu Tanggapan --}}
    <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-yellow-500 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Menunggu Tanggapan</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $stats['waiting_response'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Sudah diteruskan</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-clock text-yellow-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('sipeka.followup.index') }}" class="text-xs text-yellow-600 hover:underline mt-2 block no-print">Monitor →</a>
    </div>

    {{-- Selesai --}}
    <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-green-500 card-hover">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 mb-1">Selesai</p>
                <p class="text-3xl font-bold text-green-600">{{ $stats['resolved'] }}</p>
                @php
                    $pct = $stats['total'] > 0 ? round(($stats['resolved'] / $stats['total']) * 100) : 0;
                @endphp
                <p class="text-xs text-gray-400 mt-1">{{ $pct }}% terselesaikan</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
        </div>
        <a href="{{ route('sipeka.complaints.index') }}?status=resolved" class="text-xs text-green-500 hover:underline mt-2 block no-print">Lihat →</a>
    </div>
</div>

{{-- Grafik & Sumber Keluhan --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">

    {{-- Grafik Tren Bulanan --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-chart-bar text-blue-600"></i>
                Tren Keluhan Bulanan {{ $period }}
            </h3>
            <a href="{{ route('sipeka.period.select') }}"
               class="text-xs bg-blue-100 text-blue-700 px-3 py-1.5 rounded-lg hover:bg-blue-200 transition flex items-center gap-1">
                <i class="fas fa-exchange-alt"></i> Ganti Periode
            </a>
        </div>
        <canvas id="monthlyChart" height="120"></canvas>
        <noscript>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-xs text-center border-collapse">
                    <tr>
                        @foreach(['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'] as $m)
                        <th class="border border-gray-200 px-2 py-1 bg-gray-50">{{ $m }}</th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach(array_values($monthlyData) as $count)
                        <td class="border border-gray-200 px-2 py-1">{{ $count }}</td>
                        @endforeach
                    </tr>
                </table>
            </div>
        </noscript>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('monthlyChart');
                if (!ctx) return;
                const currentMonth = {{ now()->month }} - 1; // 0-indexed
                const colors = Array.from({length: 12}, (_, i) =>
                    i === currentMonth ? '#2563EB' : '#BFDBFE'
                );
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
                        datasets: [{
                            label: 'Jumlah Keluhan',
                            data: @json(array_values($monthlyData)),
                            backgroundColor: colors,
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: ctx => ctx.parsed.y + ' keluhan'
                                }
                            }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } }
                        }
                    }
                });
            });
        </script>
    </div>

    {{-- Rekapitulasi Sumber Keluhan --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
            <i class="fas fa-satellite-dish text-blue-600 text-sm"></i>
            Sumber Keluhan
        </h3>
        @php
        $sources = [
            ['key' => 'direct',         'label' => 'Langsung',        'color' => 'bg-orange-500'],
            ['key' => 'google_review',  'label' => 'Google Review',   'color' => 'bg-green-500'],
            ['key' => 'instagram_dm',   'label' => 'DM Sosmed',       'color' => 'bg-pink-500'],
            ['key' => 'call_center',    'label' => 'Call Center',     'color' => 'bg-blue-500'],
            ['key' => 'google_form',    'label' => 'Google Form',     'color' => 'bg-yellow-500'],
            ['key' => 'sosmed_comment', 'label' => 'Komentar Sosmed', 'color' => 'bg-purple-500'],
            ['key' => 'mobile_jkn',     'label' => 'Mobile JKN',      'color' => 'bg-teal-500'],
            ['key' => 'elapor',         'label' => 'e-Lapor',         'color' => 'bg-red-400'],
            ['key' => 'kotak_saran',    'label' => 'Kotak Saran',     'color' => 'bg-gray-500'],
            ['key' => 'lainnya',        'label' => 'Lain-lain',       'color' => 'bg-gray-400'],
        ];
        $hasSource = collect($sources)->some(fn($s) => ($stats[$s['key']] ?? 0) > 0);
        @endphp
        <div class="space-y-1.5">
            @foreach($sources as $src)
            @if(($stats[$src['key']] ?? 0) > 0)
            <a href="{{ route('sipeka.complaints.index', ['source' => $src['key']]) }}"
               class="flex items-center gap-2.5 rounded-lg px-2 py-1.5 hover:bg-blue-50 transition group">
                <div class="w-2.5 h-2.5 rounded-full {{ $src['color'] }} flex-shrink-0"></div>
                <span class="text-sm text-gray-700 flex-1 truncate">{{ $src['label'] }}</span>
                <span class="text-xs font-bold text-gray-700 bg-gray-100 group-hover:bg-blue-100 px-2 py-0.5 rounded-full">
                    {{ $stats[$src['key']] }}
                </span>
            </a>
            @endif
            @endforeach
            @if(!$hasSource)
            <p class="text-sm text-gray-400 py-3 text-center">Belum ada keluhan pada periode ini.</p>
            @endif
        </div>
    </div>
</div>

{{-- Monitoring Per Bidang --}}
@if($departmentStats->isNotEmpty())
<div class="bg-white rounded-xl shadow-sm p-5 mb-5">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-gray-800 flex items-center gap-2">
            <i class="fas fa-building text-blue-600"></i>
            Monitoring Tindak Lanjut Per Bidang
        </h3>
        <a href="{{ route('sipeka.followup.index') }}" class="text-xs text-blue-600 hover:underline">
            Lihat semua yang belum →
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-500 border-b border-gray-100">
                    <th class="text-left font-medium pb-2">Bidang / Unit</th>
                    <th class="text-center font-medium pb-2">Total</th>
                    <th class="text-center font-medium pb-2">Ditanggapi</th>
                    <th class="text-center font-medium pb-2">Belum</th>
                    <th class="text-left font-medium pb-2 pl-4">Progress</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($departmentStats->sortByDesc('pending') as $dept)
                <tr class="hover:bg-gray-50">
                    <td class="py-2.5 font-medium text-gray-700">{{ $dept['name'] }}</td>
                    <td class="py-2.5 text-center text-gray-600">{{ $dept['total'] }}</td>
                    <td class="py-2.5 text-center text-green-600 font-medium">{{ $dept['responded'] }}</td>
                    <td class="py-2.5 text-center">
                        @if($dept['pending'] > 0)
                        <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-0.5 rounded-full">
                            {{ $dept['pending'] }}
                        </span>
                        @else
                        <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="py-2.5 pl-4">
                        @php $pctDept = $dept['total'] > 0 ? round(($dept['responded']/$dept['total'])*100) : 0; @endphp
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full {{ $pctDept == 100 ? 'bg-green-500' : 'bg-blue-500' }}"
                                     style="width: {{ $pctDept }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500 w-8 text-right">{{ $pctDept }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Keluhan Terbaru + Aksi Cepat --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Keluhan Terbaru --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                <i class="fas fa-list text-blue-600"></i>
                Keluhan Terbaru
            </h3>
            <a href="{{ route('sipeka.complaints.index') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
                Lihat semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="space-y-1">
            @forelse($recentComplaints as $complaint)
            @php
                $statusColors = [
                    'pending'     => 'bg-yellow-100 text-yellow-700',
                    'in_progress' => 'bg-blue-100 text-blue-700',
                    'resolved'    => 'bg-green-100 text-green-700',
                    'rejected'    => 'bg-red-100 text-red-700',
                ];
                $statusLabels = [
                    'pending'     => 'Menunggu',
                    'in_progress' => 'Diproses',
                    'resolved'    => 'Selesai',
                    'rejected'    => 'Ditolak',
                ];
            @endphp
            <a href="{{ route('sipeka.complaints.show', $complaint) }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-0.5">
                        <span class="text-xs font-mono text-gray-400">{{ $complaint->complaint_number }}</span>
                    </div>
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $complaint->reporter_name }}</p>
                    <p class="text-xs text-gray-500 truncate">
                        {{ $complaint->assignedToDepartment->name ?? '<span class="text-orange-500">Belum diteruskan</span>' }}
                    </p>
                </div>
                <div class="text-right flex-shrink-0 space-y-1">
                    <span class="block text-xs px-2 py-0.5 rounded-full font-medium {{ $statusColors[$complaint->status] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $statusLabels[$complaint->status] ?? $complaint->status }}
                    </span>
                    <span class="block text-xs text-gray-400">{{ $complaint->created_at->diffForHumans() }}</span>
                </div>
            </a>
            @empty
            <div class="text-center py-8 text-gray-400">
                <i class="fas fa-inbox text-3xl mb-2 block"></i>
                <p class="text-sm">Belum ada keluhan di periode {{ $period }}</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div class="space-y-4">
        @if($user->hasAnyPermission(['*', 'receive_complaints', 'view_all_complaints']))
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="fas fa-bolt text-yellow-500 text-sm"></i> Aksi Cepat
            </h3>
            <div class="space-y-2">
                <a href="{{ route('sipeka.complaints.create') }}"
                   class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-plus"></i> Input Keluhan Baru
                </a>
                <a href="{{ route('sipeka.followup.index') }}"
                   class="w-full bg-orange-100 hover:bg-orange-200 text-orange-700 text-sm font-medium py-2.5 px-4 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-tasks"></i> Tindak Lanjut
                    @if($stats['waiting_response'] > 0)
                    <span class="ml-auto bg-orange-500 text-white text-xs px-1.5 py-0.5 rounded-full">
                        {{ $stats['waiting_response'] }}
                    </span>
                    @endif
                </a>
                <a href="{{ route('sipeka.reports.index') }}"
                   class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium py-2.5 px-4 rounded-lg transition flex items-center gap-2">
                    <i class="fas fa-chart-pie"></i> Laporan Keluhan
                </a>
            </div>
        </div>
        @endif

        {{-- Ringkasan Status --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-3 text-sm flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-600"></i> Ringkasan Status
            </h3>
            <div class="space-y-2">
                <div class="flex items-center gap-2 text-sm">
                    <div class="w-2.5 h-2.5 rounded-full bg-orange-400 flex-shrink-0"></div>
                    <span class="text-gray-600 flex-1">Menunggu Tanggapan</span>
                    <span class="font-semibold text-gray-800">{{ $stats['waiting_response'] }}</span>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <div class="w-2.5 h-2.5 rounded-full bg-blue-400 flex-shrink-0"></div>
                    <span class="text-gray-600 flex-1">Sudah Ditanggapi</span>
                    <span class="font-semibold text-gray-800">{{ $stats['total'] - $stats['not_forwarded'] - $stats['waiting_response'] }}</span>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <div class="w-2.5 h-2.5 rounded-full bg-green-400 flex-shrink-0"></div>
                    <span class="text-gray-600 flex-1">Selesai</span>
                    <span class="font-semibold text-gray-800">{{ $stats['resolved'] }}</span>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <div class="w-2.5 h-2.5 rounded-full bg-orange-200 flex-shrink-0"></div>
                    <span class="text-gray-600 flex-1">Belum Diteruskan</span>
                    <span class="font-semibold text-gray-800">{{ $stats['not_forwarded'] }}</span>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <div class="w-2.5 h-2.5 rounded-full bg-red-400 flex-shrink-0"></div>
                    <span class="text-gray-600 flex-1">Ditolak</span>
                    <span class="font-semibold text-gray-800">{{ $stats['rejected'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
