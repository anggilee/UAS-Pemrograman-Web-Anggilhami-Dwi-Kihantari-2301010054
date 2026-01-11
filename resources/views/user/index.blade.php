<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>MyMusic - Player</title>
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.2); border-radius: 10px; }
        
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-900 via-purple-900 to-blue-900 text-white flex h-screen overflow-hidden font-sans">

    <aside class="w-72 glass flex flex-col z-10 relative">
        <div class="p-10">
            <h1 class="text-3xl font-black tracking-tighter italic text-white">
                MyMusic<span class="text-blue-400">.</span>
            </h1>
        </div>
        
        <nav class="px-6 space-y-3">
            <a href="{{ route('user.index') }}" class="flex items-center gap-4 px-6 py-4 bg-white/20 rounded-2xl text-white font-bold shadow-xl transition-all border border-white/30 group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                Home
            </a>

            <a href="{{ route('user.profile') }}" class="flex items-center gap-4 px-6 py-4 text-white/70 hover:text-white hover:bg-white/10 rounded-2xl transition-all group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 group-hover:text-blue-400 transition-colors">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                My Profile
            </a>
        </nav>

        <div class="px-8 mt-10 mb-6">
            <div class="p-5 rounded-[2rem] bg-gradient-to-br from-white/5 to-transparent border border-white/10 relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-16 h-16 bg-blue-500/10 blur-2xl rounded-full"></div>
                <p class="text-[9px] font-black text-blue-400 uppercase tracking-[0.3em] mb-3">Music Insight</p>
                <div class="flex flex-col gap-3">
                    <p class="text-[11px] text-white/60 leading-relaxed italic">"Music is the shorthand of emotion."</p>
                    <div class="flex items-end gap-1 h-4 opacity-40">
                        <div class="w-1 bg-white h-2 animate-bounce"></div>
                        <div class="w-1 bg-white h-4 animate-bounce [animation-delay:-0.2s]"></div>
                        <div class="w-1 bg-white h-3 animate-bounce [animation-delay:-0.4s]"></div>
                        <div class="w-1 bg-white h-1 animate-bounce [animation-delay:-0.1s]"></div>
                        <div class="w-1 bg-white h-2 animate-bounce [animation-delay:-0.3s]"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 mt-auto bg-black/20">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center font-bold shadow-lg text-white">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-[10px] text-white/50 uppercase font-bold tracking-widest">Logged in as</p>
                    <p class="font-bold text-sm truncate text-white">{{ Auth::user()->name }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full py-3 bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 rounded-xl transition-all font-bold text-xs uppercase tracking-widest flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-red-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col relative z-10 overflow-hidden">
        <header class="p-8 flex justify-between items-center">
            <form action="{{ route('user.index') }}" method="GET" class="w-full max-w-lg relative group">
                <input type="text" name="search" id="searchInput" list="song-suggestions" 
                    placeholder="Cari judul lagu atau nama artis..." 
                    value="{{ request('search') }}"
                    class="w-full bg-white/10 border border-white/20 p-4 pl-14 rounded-2xl outline-none focus:border-blue-400 focus:bg-white/20 transition-all text-sm text-white placeholder-white/50"
                    autocomplete="off">
                
                <datalist id="song-suggestions">
                    @foreach($musics as $m)
                        <option value="{{ $m->title }}">
                        <option value="{{ $m->artist }}">
                    @endforeach
                </datalist>

                <button type="submit" class="absolute left-5 top-[18px] opacity-40 hover:opacity-100 transition-opacity">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-white">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
    </svg>
</button>
            </form>

            <div class="text-right">
                <p class="text-[10px] text-blue-300 font-bold uppercase tracking-[0.2em]">Current Date</p>
                <p class="text-sm font-medium text-white">{{ date('d M Y') }}</p>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto px-10 pb-40">
            <div class="mb-12">
                <h2 class="text-5xl font-black mb-3 tracking-tighter">FOR <span class="text-blue-400">YOU</span></h2>
                <p class="text-white/60">Berdasarkan lagu yang ditambahkan Admin baru-baru ini.</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
                @forelse($musics as $m)
                <div onclick="playMusic('{{ asset('storage/'.$m->file_path) }}', '{{ $m->title }}', '{{ $m->artist }}', '{{ $m->cover_path ? asset('storage/'.$m->cover_path) : 'https://placehold.co/400' }}')"
                    class="group glass p-5 rounded-[2.5rem] hover:bg-white/20 transition-all duration-500 cursor-pointer hover:-translate-y-2 shadow-2xl text-left">
                    
                    <div class="aspect-square rounded-[2rem] overflow-hidden mb-5 relative shadow-lg">
                        <img src="{{ $m->cover_path ? asset('storage/'.$m->cover_path) : 'https://placehold.co/400' }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-center justify-center">
                            <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center shadow-2xl">
                                <span class="text-2xl text-white">▶</span>
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="font-bold truncate text-lg text-white">{{ $m->title }}</h4>
                    <p class="text-xs text-white/60 font-medium truncate">{{ $m->artist }}</p>
                    
                    <div class="mt-4">
                        <span class="text-[9px] bg-blue-500/20 text-blue-300 border border-blue-500/30 px-3 py-1 rounded-full font-black uppercase tracking-widest">
                            {{ $m->genre ?? 'Pop' }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-24 bg-white/5 rounded-[3.5rem] border border-dashed border-white/10 text-center backdrop-blur-md">
                    <div class="flex justify-center mb-6">
                        <div class="p-6 bg-white/5 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-12 h-12 text-white/20">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 1 0 10.607 10.607Z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-medium text-white/80">Lagu tidak ditemukan</h3>
                    <p class="text-white/40 mt-2 text-sm italic">Pencarian untuk "{{ request('search') }}" tidak tersedia.</p>
                    <a href="{{ route('user.index') }}" class="mt-8 inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest bg-white/5 hover:bg-white/10 text-white px-8 py-3 rounded-full border border-white/10 transition-all">
                        Reset Pencarian
                    </a>
                </div>
                @endforelse
            </div>
        </section>
    </main>

    <div id="musicPlayer" class="fixed bottom-10 left-1/2 -translate-x-1/2 w-[90%] md:w-[800px] glass p-5 rounded-[3rem] flex items-center gap-8 shadow-2xl transform translate-y-60 transition-all duration-700 ease-out z-50">
        <div class="flex items-center gap-5 w-1/3 text-left">
            <img id="playerCover" src="" class="w-16 h-16 rounded-2xl object-cover shadow-lg border border-white/20">
            <div class="overflow-hidden">
                <h5 id="playerTitle" class="font-bold text-base truncate text-white">Judul Lagu</h5>
                <p id="playerArtist" class="text-[10px] text-blue-300 uppercase font-black tracking-widest truncate">Nama Artis</p>
            </div>
        </div>
        <div class="flex-1">
            <audio id="mainAudio" controls class="w-full h-10 invert opacity-80"></audio>
        </div>
        <button onclick="closePlayer()" class="w-10 h-10 flex items-center justify-center bg-white/10 hover:bg-white/20 rounded-full transition-all text-white">✕</button>
    </div>

    <script>
        const player = document.getElementById('musicPlayer');
        const audio = document.getElementById('mainAudio');
        const pCover = document.getElementById('playerCover');
        const pTitle = document.getElementById('playerTitle');
        const pArtist = document.getElementById('playerArtist');

        function playMusic(file, title, artist, cover) {
            pCover.src = cover;
            pTitle.innerText = title;
            pArtist.innerText = artist;
            audio.src = file;
            player.classList.remove('translate-y-60');
            audio.play();
        }

        function closePlayer() {
            player.classList.add('translate-y-60');
            audio.pause();
        }
    </script>
</body>
</html>