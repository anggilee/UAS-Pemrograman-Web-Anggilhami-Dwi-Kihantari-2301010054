<!DOCTYPE html>
<html>
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-950 text-white p-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Music List (Admin)</h1>
        <a href="{{ route('music.create') }}" class="bg-blue-600 px-4 py-2 rounded mb-4 inline-block">Tambah Lagu</a>
        
        <table class="w-full mt-6 bg-white/5 rounded-lg overflow-hidden">
            <thead class="bg-white/10">
                <tr><th class="p-3">Judul</th><th class="p-3">Artis</th><th class="p-3">Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($musics as $music)
                <tr class="border-t border-white/10">
                    <td class="p-3">{{ $music->title }}</td>
                    <td class="p-3">{{ $music->artist }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('music.edit', $music->id) }}" class="text-yellow-400">Edit</a>
                        <form action="{{ route('music.destroy', $music->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="text-red-500">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>