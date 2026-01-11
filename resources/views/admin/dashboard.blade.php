<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Admin Dashboard - MyMusic</title>
    <style>
        /* Paksa satu layar tanpa scroll body */
        body, html { height: 100%; overflow: hidden; margin: 0; }
        
        /* Scrollbar tipis transparan untuk area tabel */
        .table-area::-webkit-scrollbar { width: 5px; }
        .table-area::-webkit-scrollbar-track { background: transparent; }
        .table-area::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.3); border-radius: 10px; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-tr from-[#00d2ff] via-[#9d50bb] to-[#ff00cc] text-white font-sans h-screen flex items-center justify-center p-8">

    <div class="w-full h-full glass-panel rounded-[3rem] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] flex flex-col overflow-hidden relative">
        
        <header class="px-12 py-8 flex justify-between items-center border-b border-white/20 bg-white/5 relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center border border-white/30 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 18H7.5m9-6h2.25m-2.25 0a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 12h8.25" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-black tracking-tighter uppercase italic leading-none">Admin Panel</h1>
                    <p class="text-[10px] font-black text-white/60 tracking-[0.4em] uppercase mt-1">MyMusic Station</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('music.create') }}" class="flex items-center gap-2 bg-white text-pink-600 hover:bg-pink-50 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add Track
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 bg-red-500 hover:bg-red-600 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 flex flex-col min-h-0 relative z-10 px-12">
            
            <div class="py-8 flex gap-12">
                <div class="group">
                    <p class="text-[9px] font-black text-white/50 uppercase tracking-[0.3em]">Total Tracks</p>
                    <p class="text-3xl font-black">{{ count($musics) }}</p>
                </div>
                <div class="w-[1px] h-12 bg-white/20"></div>
                <div class="group">
                    <p class="text-[9px] font-black text-white/50 uppercase tracking-[0.3em]">Admin User</p>
                    <p class="text-3xl font-black italic">{{ Auth::user()->name }}</p>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto table-area mb-8 rounded-[2rem] bg-black/10 border border-white/10">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-[#7e22ce] z-20">
                        <tr>
                            <th class="py-5 px-6 text-[10px] font-black text-white uppercase tracking-widest">Song Details</th>
                            <th class="py-5 px-6 text-[10px] font-black text-white uppercase tracking-widest">Artist</th>
                            <th class="py-5 px-6 text-[10px] font-black text-white uppercase tracking-widest">Genre</th>
                            <th class="py-5 px-6 text-[10px] font-black text-white uppercase tracking-widest text-center">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        @foreach($musics as $m)
                        <tr class="hover:bg-white/5 transition-all group">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden shadow-lg border border-white/20">
                                        <img src="{{ asset('storage/'.$m->cover_path) }}" class="w-full h-full object-cover">
                                    </div>
                                    <span class="font-bold text-base tracking-tight">{{ $m->title }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-sm font-medium text-white/70">{{ $m->artist }}</td>
                            <td class="py-4 px-6">
                                <span class="text-[9px] font-black bg-white/20 text-white border border-white/30 px-3 py-1 rounded-full uppercase tracking-tighter">
                                    {{ $m->genre ?? 'General' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex justify-center items-center gap-3">
                                    <a href="{{ route('music.edit', $m->id) }}" class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-500 hover:bg-blue-400 transition-all shadow-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-white">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('music.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus lagu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-600 hover:bg-red-500 transition-all shadow-lg">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-white">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>