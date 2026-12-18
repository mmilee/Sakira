<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi Admin - SaKiRa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-emerald-800">SaKiRa</h1>
            <p class="mt-2 text-sm text-gray-600">Pemulihan Kata Sandi Admin</p>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <p class="mb-5 text-sm text-gray-600">
            Masukkan email resmi yang terdaftar pada akun admin. Jika sesuai, tautan pemulihan akan dikirim ke email tersebut.
        </p>

        <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    autocomplete="email"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-700 focus:outline-none focus:ring-1 focus:ring-emerald-700">
            </div>
            <button type="submit" class="w-full rounded-lg bg-emerald-800 px-4 py-2.5 font-semibold text-white hover:bg-emerald-900">
                Kirim Tautan Pemulihan
            </button>
        </form>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('login') }}" class="font-medium text-emerald-800 hover:underline">Kembali ke Login</a>
        </p>
    </main>
</body>
</html>
