<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPEKA RSUD OTISTA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="min-h-screen flex items-center justify-center" style="background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 60%, #1e40af 100%);">
    <div class="w-full max-w-md px-4">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                <i class="fas fa-hospital text-blue-700 text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">SIPEKA</h1>
            <p class="text-blue-200 mt-1">Sistem Pelaporan Keluhan Pelanggan</p>
            <p class="text-blue-300 text-sm">RSUD OTO ISKANDAR DI NATA BANDUNG</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">Masuk ke Sistem</h2>

            @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('sipeka.login.post') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-envelope mr-1 text-blue-600"></i> Email
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                               placeholder="email@rsudotista.id" required autofocus>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            <i class="fas fa-lock mr-1 text-blue-600"></i> Password
                        </label>
                        <input type="password" name="password"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                               placeholder="••••••••" required>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="mr-2">
                        <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt"></i>
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center text-blue-300 text-xs mt-6">
            &copy; {{ date('Y') }} RSUD OTO ISKANDAR DI NATA BANDUNG<br>
            REPEH RAPIH KERTA RAHARJA
        </p>
    </div>
</body>
</html>
