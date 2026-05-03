<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Avento</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 h-screen flex items-center justify-center p-4">
    <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl w-full max-w-md border border-gray-100">
        <img src="{{ asset('assets/img/aventologo.png') }}" alt="Logo" class="h-24 mx-auto mb-6">
        <h2 class="text-3xl font-extrabold text-[#3B3B7A] text-center mb-2">Admin Login</h2>
        <p class="text-gray-500 text-center mb-8">Silakan masuk untuk mengelola event</p>

        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-3 rounded-xl mb-6 text-center font-medium">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-gray-700 font-bold mb-2 ml-1">Email</label>
                <input type="email" name="email" placeholder="Masukkan email admin" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:border-indigo-500 outline-none transition" required>
            </div>
            <div>
                <label class="block text-gray-700 font-bold mb-2 ml-1">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" class="w-full px-5 py-4 rounded-2xl border border-gray-200 focus:border-indigo-500 outline-none transition" required>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-[#083575] to-[#3a80c6] text-white py-4 rounded-2xl font-bold shadow-lg hover:shadow-indigo-200 transition-all transform active:scale-95">
                Masuk Sekarang
            </button>
        </form>
        <div class="mt-8 text-center text-gray-400 text-sm">
            &copy; 2026 Avento Event Center
        </div>
    </div>
</body>
</html>