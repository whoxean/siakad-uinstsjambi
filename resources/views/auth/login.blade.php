<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD UIN STS Jambi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-emerald-950 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden border-t-4 border-amber-500">
        <div class="bg-emerald-900 p-6 text-center text-white">
            <img src="{{ asset('images/logo-uin.png') }}" alt="Logo UIN STS Jambi" class="w-20 h-20 mx-auto mb-3 object-contain">
            <h1 class="text-2xl font-bold tracking-wide">SIAKAD UIN STS JAMBI</h1>
            <p class="text-amber-300 text-sm mt-1">Sistem Informasi Akademik Terpadu</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="p-6 space-y-4">
            @csrf
            @if ($errors->any())
                <div class="bg-red-50 text-red-700 p-3 rounded text-sm border border-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">NIM / NIP</label>
                <input type="text" name="nim" value="{{ old('nim') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none"
                    placeholder="Masukkan NIM / NIP">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none"
                    placeholder="••••••••">
            </div>

            <button type="submit"
                class="w-full bg-emerald-800 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg transition">
                Masuk ke Portal
            </button>
        </form>
    </div>
</body>
</html>