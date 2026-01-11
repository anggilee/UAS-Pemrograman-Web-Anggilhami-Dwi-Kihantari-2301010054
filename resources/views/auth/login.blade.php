<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Login - Music App</title>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-purple-900 to-blue-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/20 w-full max-w-md text-white text-center shadow-2xl">
        <h2 class="text-3xl font-bold mb-6">Login <span class="text-blue-400">Music</span></h2>

        @if(session('success'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                <span>✅</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/20 border border-red-500 text-red-200 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                <span>⚠️</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4 text-left">
            @csrf
            <div>
                <label class="text-xs font-semibold text-blue-300 ml-1 uppercase tracking-wider">Email Address</label>
                <input type="email" name="email" placeholder="example@mail.com" 
                    class="w-full p-3 mt-1 rounded-xl bg-white/10 border border-white/20 outline-none focus:border-blue-400 transition" required>
            </div>

            <div>
                <label class="text-xs font-semibold text-blue-300 ml-1 uppercase tracking-wider">Password</label>
                <input type="password" name="password" placeholder="••••••••" 
                    class="w-full p-3 mt-1 rounded-xl bg-white/10 border border-white/20 outline-none focus:border-blue-400 transition" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 py-3 rounded-xl font-bold transition shadow-lg shadow-blue-600/20 mt-2">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-sm text-gray-300">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-400 font-bold hover:underline">Daftar Sekarang</a>
        </p>
    </div>
</body>
</html>