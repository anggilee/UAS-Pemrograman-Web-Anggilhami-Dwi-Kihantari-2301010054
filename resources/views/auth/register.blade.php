<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Register</title>
</head>
<body class="bg-slate-900 text-white flex items-center justify-center min-h-screen">
    <form action="{{ route('register') }}" method="POST" class="bg-white/10 p-8 rounded-xl w-96 space-y-4">
        @csrf
        <h2 class="text-2xl font-bold text-center">Register Music Account</h2>
        <input type="text" name="nim" placeholder="NIM" class="w-full p-2 rounded bg-slate-800 border border-white/10" required>
        <input type="text" name="kode_prodi" placeholder="Kode Prodi" class="w-full p-2 rounded bg-slate-800 border border-white/10" required>
        <input type="text" name="name" placeholder="Nama Lengkap" class="w-full p-2 rounded bg-slate-800 border border-white/10" required>
        <select name="jk" class="w-full p-2 rounded bg-slate-800 border border-white/10">
            <option value="Pria">Pria</option>
            <option value="Wanita">Wanita</option>
        </select>
        <input type="text" name="jabatan" placeholder="Jabatan" class="w-full p-2 rounded bg-slate-800 border border-white/10" required>
        <input type="text" name="no_tlpn" placeholder="No Telp" class="w-full p-2 rounded bg-slate-800 border border-white/10" required>
        <input type="email" name="email" placeholder="Email" class="w-full p-2 rounded bg-slate-800 border border-white/10" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-3 rounded bg-slate-800 border border-white/10" required>
        <button type="submit" class="w-full bg-purple-600 py-2 rounded font-bold">Daftar</button>
    </form>
</body>
</html>