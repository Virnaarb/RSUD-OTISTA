<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPEKA') - RSUD OTO ISKANDAR DI NATA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .gradient-header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 50%, #1e40af 100%);
        }
        .card-hover {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .sidebar-link {
            transition: all 0.2s;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255,255,255,0.15);
            border-left: 3px solid #fff;
        }

        /* Cetak (Ctrl+P): tanpa sidebar/top bar, tanpa area scroll, kertas A4 portrait */
        @media print {
            @page { size: A4 portrait; margin: 15mm 20mm; }
            body { background: #fff !important; }
            .app-sidebar, .app-topbar { display: none !important; }
            .app-shell, .app-content, .app-main {
                display: block !important;
                height: auto !important;
                overflow: visible !important;
            }
            .app-main { padding: 0 !important; background: #fff !important; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    @auth
    @php
        $authUser = Auth::user();
        $followupCount = \App\Models\Complaint::whereNotNull('assigned_to_department_id')
            ->whereDoesntHave('responses')
            ->where('period_year', session('active_period', date('Y')))
            ->when(
                !$authUser->hasAnyPermission(['*', 'view_all_complaints', 'receive_complaints']),
                fn($q) => $q->where('assigned_to_department_id', $authUser->department_id)
            )
            ->count();
    @endphp
    <!-- Layout dengan Sidebar untuk user yang login -->
    <div class="app-shell flex h-screen overflow-hidden">
        <!-- Sidebar — fixed, tidak ikut scroll -->
        <div class="app-sidebar w-64 gradient-header text-white flex flex-col flex-shrink-0 h-screen overflow-y-auto shadow-xl z-20">
            <!-- Logo & Brand -->
            <div class="p-5 border-b border-blue-700">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-hospital text-blue-700 text-lg"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm">SIPEKA</div>
                        <div class="text-xs text-blue-200">RSUD OTISTA</div>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-4 border-b border-blue-700 bg-blue-900 bg-opacity-30">
                <div class="text-xs text-blue-200 mb-1">Login sebagai:</div>
                <div class="font-semibold text-sm truncate">{{ Auth::user()->name }}</div>
                <div class="text-xs text-blue-300 mt-1">
                    <span class="inline-block bg-blue-600 px-2 py-0.5 rounded-full whitespace-nowrap max-w-full truncate">{{ Auth::user()->role->name ?? 'Staff' }}</span>
                </div>
                @if(Auth::user()->department)
                <div class="text-xs text-blue-300 mt-1 truncate">{{ Auth::user()->department->name }}</div>
                @endif
                @if(session('active_period'))
                <div class="mt-2 flex items-center gap-1">
                    <i class="fas fa-calendar text-yellow-300 text-xs"></i>
                    <span class="text-xs text-yellow-200 font-semibold">Periode: {{ session('active_period') }}</span>
                    <a href="{{ route('sipeka.period.select') }}" class="text-xs text-blue-300 hover:text-white ml-1">(Ganti)</a>
                </div>
                @endif
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-3 space-y-1">
                <a href="{{ route('sipeka.dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>

                {{-- PENGELOLAAN KELUHAN --}}
                <div class="pt-3 pb-1">
                    <div class="text-xs text-blue-300 uppercase tracking-wider font-semibold px-3">Pengelolaan Keluhan</div>
                </div>

                @if(Auth::user()->hasAnyPermission(['*', 'receive_complaints', 'view_all_complaints']))
                <a href="{{ route('sipeka.complaints.create') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.complaints.create') ? 'active' : '' }}">
                    <i class="fas fa-plus-circle w-5"></i>
                    <span>Input Keluhan</span>
                </a>
                @endif

                <a href="{{ route('sipeka.complaints.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.complaints.*') && !request()->routeIs('sipeka.complaints.create') ? 'active' : '' }}">
                    <i class="fas fa-list-alt w-5"></i>
                    <span>Data Keluhan</span>
                </a>

                <a href="{{ route('sipeka.followup.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.followup.*') ? 'active' : '' }}">
                    <i class="fas fa-tasks w-5"></i>
                    <span class="flex-1">Tindak Lanjut</span>
                    @if($followupCount > 0)
                    <span class="bg-orange-500 text-white text-xs font-bold px-2 py-0.5 rounded-full leading-none">
                        {{ $followupCount > 99 ? '99+' : $followupCount }}
                    </span>
                    @endif
                </a>

                {{-- PELAPORAN --}}
                <div class="pt-3 pb-1">
                    <div class="text-xs text-blue-300 uppercase tracking-wider font-semibold px-3">Pelaporan</div>
                </div>

                <a href="{{ route('sipeka.reports.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie w-5"></i>
                    <span>Laporan Keluhan</span>
                </a>

                {{-- PENGATURAN --}}
                <div class="pt-3 pb-1">
                    <div class="text-xs text-blue-300 uppercase tracking-wider font-semibold px-3">Pengaturan</div>
                </div>

                @if(Auth::user()->hasPermission('*'))
                <a href="{{ route('sipeka.admin.users.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog w-5"></i>
                    <span>Manajemen Pengguna</span>
                </a>
                <a href="{{ route('sipeka.admin.departments.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.admin.departments.*') ? 'active' : '' }}">
                    <i class="fas fa-building w-5"></i>
                    <span>Data Bidang/Unit</span>
                </a>
                <a href="{{ route('sipeka.admin.roles.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.admin.roles.*') ? 'active' : '' }}">
                    <i class="fas fa-user-shield w-5"></i>
                    <span>Role &amp; Hak Akses</span>
                </a>
                @endif

                <a href="{{ route('sipeka.manual') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm {{ request()->routeIs('sipeka.manual') ? 'active' : '' }}">
                    <i class="fas fa-book-open w-5"></i>
                    <span>Panduan</span>
                </a>
            </nav>

            <!-- Logout -->
            <div class="p-3 border-t border-blue-700 flex-shrink-0">
                <form method="POST" action="{{ route('sipeka.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm hover:bg-red-600 transition-colors">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content — punya scroll sendiri, header tidak ikut -->
        <div class="app-content flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Bar — sticky di dalam area konten -->
            <header class="app-topbar bg-white shadow-sm px-6 py-4 flex items-center justify-between flex-shrink-0 z-10">
                <div class="min-w-0">
                    <h1 class="text-lg font-semibold text-gray-800 truncate">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-500 truncate">@yield('page-subtitle', 'Sistem Pelaporan Keluhan Pelanggan')</p>
                </div>
                <div class="flex items-center gap-3 flex-shrink-0">
                    <span class="text-sm text-gray-500 hidden md:block">{{ now()->format('d F Y') }}</span>

                    {{-- Notifikasi Bell --}}
                    @php
                        $user = Auth::user();
                        $notifQuery = \App\Models\Complaint::where('status', 'pending');
                        if (!$user->hasAnyPermission(['*', 'view_all_complaints'])) {
                            if ($user->hasPermission('view_department_complaints')) {
                                $notifQuery->where('assigned_to_department_id', $user->department_id);
                            } else {
                                $notifQuery->where('assigned_to_user_id', $user->id);
                            }
                        }
                        $notifCount = $notifQuery->count();
                        $notifRecent = (clone $notifQuery)->with('assignedToDepartment')->latest()->limit(5)->get();
                    @endphp

                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="relative w-9 h-9 bg-gray-100 hover:bg-gray-200 rounded-full flex items-center justify-center transition">
                            <i class="fas fa-bell text-gray-600 text-sm"></i>
                            @if($notifCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center leading-none">
                                {{ $notifCount > 9 ? '9+' : $notifCount }}
                            </span>
                            @endif
                        </button>

                        {{-- Dropdown Notifikasi --}}
                        <div x-show="open" @click.outside="open = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100"
                             x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 top-11 w-80 bg-white rounded-xl shadow-xl border border-gray-200 z-50"
                             style="display: none;">
                            <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                                <span class="font-semibold text-gray-800 text-sm">Notifikasi</span>
                                @if($notifCount > 0)
                                <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-0.5 rounded-full">
                                    {{ $notifCount }} menunggu
                                </span>
                                @endif
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-gray-50">
                                @forelse($notifRecent as $notif)
                                <a href="{{ route('sipeka.complaints.show', $notif) }}"
                                   class="flex items-start gap-3 px-4 py-3 hover:bg-yellow-50 transition">
                                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <i class="fas fa-exclamation text-yellow-600 text-xs"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-semibold text-gray-800 truncate">{{ $notif->reporter_name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ Str::limit($notif->complaint_description, 45) }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            {{ $notif->assignedToDepartment->name ?? 'Belum ditugaskan' }} &middot; {{ $notif->created_at->diffForHumans() }}
                                        </p>
                                    </div>
                                </a>
                                @empty
                                <div class="px-4 py-6 text-center text-gray-400 text-xs">
                                    <i class="fas fa-check-circle text-green-400 text-2xl mb-2 block"></i>
                                    Tidak ada keluhan yang menunggu
                                </div>
                                @endforelse
                            </div>
                            <div class="px-4 py-3 border-t border-gray-100">
                                <a href="{{ route('sipeka.complaints.index') }}?status=pending"
                                   class="block text-center text-xs text-blue-600 hover:underline font-medium">
                                    Lihat semua keluhan menunggu →
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Page Content — area scroll utama -->
            <main class="app-main flex-1 overflow-y-auto p-6 bg-gray-100">
                @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @else
    <!-- Layout untuk halaman publik (login, dll) -->
    @yield('content')
    @endauth

    @stack('scripts')
</body>
</html>
