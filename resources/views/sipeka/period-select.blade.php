<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Periode - SIPEKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #1e40af 100%);">
    <div class="w-full max-w-md px-4">

        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg overflow-hidden">
                <img src="{{ asset('images/logo-rsud.png') }}" alt="Logo RSUD" class="w-20 h-20 object-contain"
                     onerror="this.style.display='none'; this.parentNode.innerHTML='<i class=\'fas fa-hospital text-blue-700 text-3xl\'></i>'">
            </div>
            <h1 class="text-2xl font-bold text-white">SIPEKA</h1>
            <p class="text-blue-200 text-sm">RSUD OTO ISKANDAR DI NATA</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-6">
                <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-calendar-alt text-blue-600 text-2xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">Pilih Periode Laporan</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Pilih tahun untuk membuka data keluhan. Data setiap tahun terpisah.
                </p>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 mb-5 flex items-start gap-2.5">
                <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                <p class="text-xs text-blue-800">
                    Periode baru muncul otomatis setiap pergantian tahun. Periode
                    <strong>{{ $years[0] + 1 }}</strong> akan tersedia saat tahun tersebut dimulai.
                </p>
            </div>

            <!-- Info user -->
            <div class="bg-blue-50 rounded-lg p-3 mb-5 flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500">{{ Auth::user()->role->name ?? '' }} • {{ Auth::user()->department->name ?? '' }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('sipeka.period.set') }}">
                @csrf

                <!-- Pilih tahun -->
                <div class="space-y-3 mb-6">
                    @foreach($years as $year)
                    <label class="flex items-center gap-3 p-4 border-2 rounded-xl cursor-pointer transition
                        {{ $year == date('Y') ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50' }}">
                        <input type="radio" name="period_year" value="{{ $year }}"
                               class="w-5 h-5 text-blue-600"
                               {{ $activePeriod == $year ? 'checked' : '' }}>
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800 flex items-center gap-2">
                                {{ $year }}
                                @if($year == date('Y'))
                                <span class="text-xs bg-blue-600 text-white px-2 py-0.5 rounded-full">Tahun Berjalan</span>
                                @endif
                                @if($year == $activePeriod)
                                <span class="text-xs bg-green-600 text-white px-2 py-0.5 rounded-full">Aktif</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400">Periode Januari - Desember {{ $year }}</div>
                        </div>
                        <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                    </label>
                    @endforeach
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 px-4 rounded-xl transition flex items-center justify-center gap-2">
                    <i class="fas fa-door-open"></i>
                    Buka Periode Terpilih
                </button>
            </form>

            <!-- Logout -->
            <form method="POST" action="{{ route('sipeka.logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full text-sm text-gray-500 hover:text-red-600 py-2 transition flex items-center justify-center gap-1">
                    <i class="fas fa-sign-out-alt text-xs"></i> Keluar
                </button>
            </form>
        </div>

        <p class="text-center text-blue-300 text-xs mt-5">
            &copy; {{ date('Y') }} RSUD OTO ISKANDAR DI NATA • REPEH RAPIH KERTA RAHARJA
        </p>
    </div>
</body>
</html>
