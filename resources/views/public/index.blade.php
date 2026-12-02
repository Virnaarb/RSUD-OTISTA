<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPEKA - RSUD OTO ISKANDAR DI NATA BANDUNG</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 to-blue-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9d/Coat_of_arms_of_West_Java.svg/200px-Coat_of_arms_of_West_Java.svg.png" 
                     alt="Logo" class="h-32">
            </div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">SIPEKA</h1>
            <p class="text-xl text-gray-600">Sistem Pelaporan Keluhan</p>
            <p class="text-lg text-gray-500">RSUD OTO ISKANDAR DI NATA BANDUNG</p>
        </div>

        <!-- Main Content -->
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
                Laporkan Keluhan Anda Di SIPEKA!
            </h2>
            
            <div class="space-y-4 mb-8">
                <p class="text-gray-600 text-center">
                    Kami berkomitmen untuk memberikan pelayanan terbaik. 
                    Sampaikan keluhan atau masukan Anda melalui sistem ini.
                </p>
            </div>

            <div class="flex flex-col gap-4">
                <a href="{{ route('complaint.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-6 rounded-lg text-center transition duration-200 shadow-md">
                    📝 Buat Laporan Keluhan
                </a>
                
                <a href="/admin" 
                   class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-4 px-6 rounded-lg text-center transition duration-200 shadow-md">
                    🔐 Login Staff/Admin
                </a>
            </div>

            <!-- Info -->
            <div class="mt-8 p-4 bg-blue-50 rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-2">Informasi:</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>✓ Laporan Anda akan ditangani dengan serius</li>
                    <li>✓ Identitas pelapor dijaga kerahasiaannya</li>
                    <li>✓ Anda akan mendapatkan nomor laporan untuk tracking</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-gray-500 text-sm">
            <p>&copy; {{ date('Y') }} RSUD OTO ISKANDAR DI NATA BANDUNG</p>
            <p class="mt-1">REPEH RAPIH KERTA RAHARJA</p>
        </div>
    </div>
</body>
</html>
