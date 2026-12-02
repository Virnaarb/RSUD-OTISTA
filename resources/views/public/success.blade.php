<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Berhasil - SIPEKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-blue-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <!-- Success Card -->
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <div class="mb-6">
                    <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>

                <h1 class="text-3xl font-bold text-gray-800 mb-4">Laporan Berhasil Dikirim!</h1>
                
                <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 mb-6">
                    <p class="text-sm text-gray-600 mb-2">Nomor Laporan Anda:</p>
                    <p class="text-3xl font-bold text-blue-600">{{ session('complaint_number') }}</p>
                </div>

                <div class="text-left bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="font-semibold text-gray-800 mb-3">Informasi Penting:</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Simpan nomor laporan ini untuk tracking status keluhan Anda</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Laporan Anda akan segera ditinjau oleh tim kami</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Anda akan dihubungi melalui nomor telepon yang terdaftar</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 mr-2">✓</span>
                            <span>Terima kasih atas kepercayaan Anda kepada RSUD OTO ISKANDAR DI NATA</span>
                        </li>
                    </ul>
                </div>

                <a href="{{ route('home') }}" 
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg transition duration-200">
                    Kembali ke Beranda
                </a>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} RSUD OTO ISKANDAR DI NATA BANDUNG</p>
                <p class="mt-1">REPEH RAPIH KERTA RAHARJA</p>
            </div>
        </div>
    </div>
</body>
</html>
