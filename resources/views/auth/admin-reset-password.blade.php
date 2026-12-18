<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Kata Sandi - SaKiRa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-50 px-4">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-emerald-800">SaKiRa</h1>
            <p class="mt-2 text-sm text-gray-600">Buat Kata Sandi Baru</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email admin</label>
                <input id="email" name="email" type="email" value="{{ old('email', request('email')) }}" required
                    autocomplete="email"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-700 focus:outline-none focus:ring-1 focus:ring-emerald-700">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-gray-700">Kata sandi baru</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-700 focus:outline-none focus:ring-1 focus:ring-emerald-700">
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">Ulangi kata sandi baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-emerald-700 focus:outline-none focus:ring-1 focus:ring-emerald-700">
            </div>

            <button type="submit" class="w-full rounded-lg bg-emerald-800 px-4 py-2.5 font-semibold text-white hover:bg-emerald-900">
                Simpan Kata Sandi Baru
            </button>
        </form>
    </main>
</body>
</html>
