<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>My Profile - MyMusic</title>
    <style>
        /* Mengunci layar agar tidak bisa di-scroll */
        body, html {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#1e1b4b] via-[#312e81] to-[#1e1b4b] flex items-center justify-center p-6 text-white font-sans">

    <a href="{{ route('user.index') }}" class="absolute top-8 left-8 flex items-center gap-2 text-white/50 hover:text-white transition-all group z-50">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover:-translate-x-1 transition-transform">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>
        <span class="text-sm font-bold uppercase tracking-widest">Back to Player</span>
    </a>

    <div class="w-full max-w-md relative">
        <div class="absolute -top-10 -left-10 w-32 h-32 bg-blue-500/30 blur-[60px] rounded-full"></div>
        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-purple-500/30 blur-[60px] rounded-full"></div>

        <div class="bg-white/10 backdrop-blur-2xl border border-white/20 rounded-[3rem] overflow-hidden shadow-2xl relative z-10">
            
            <div class="h-32 bg-gradient-to-r from-blue-600 to-purple-600 relative">
                <div class="absolute -bottom-12 left-1/2 -translate-x-1/2">
                    <div class="w-24 h-24 rounded-full border-4 border-[#312e81] bg-indigo-500 flex items-center justify-center text-3xl font-black shadow-xl">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </div>

            <div class="pt-16 pb-10 px-8 text-center">
                <h2 class="text-2xl font-black tracking-tight">{{ Auth::user()->name }}</h2>
                <p class="text-blue-400 text-xs font-bold uppercase tracking-[0.3em] mb-6">Premium Member</p>

                <div class="grid grid-cols-2 gap-4 text-left bg-black/20 p-4 rounded-2xl border border-white/5">
                    <div>
                        <p class="text-[10px] text-white/40 uppercase font-bold">NIM</p>
                        <p class="text-sm font-medium">22010100123</p> 
                    </div>
                    <div>
                        <p class="text-[10px] text-white/40 uppercase font-bold">Program Studi</p>
                        <p class="text-sm font-medium">Teknik Informatika</p>
                    </div>
                </div>

                <div class="mt-8 flex justify-around border-t border-white/10 pt-6">
                    <div>
                        <p class="text-lg font-black text-white">124</p>
                        <p class="text-[9px] text-white/40 uppercase font-bold tracking-widest">Songs Heard</p>
                    </div>
                    <div class="border-x border-white/10 px-6">
                        <p class="text-lg font-black text-white">12</p>
                        <p class="text-[9px] text-white/40 uppercase font-bold tracking-widest">Playlists</p>
                    </div>
                    <div>
                        <p class="text-lg font-black text-white">48</p>
                        <p class="text-[9px] text-white/40 uppercase font-bold tracking-widest">Artists</p>
                    </div>
                </div>
            </div>

            <div class="flex items-end justify-center gap-1 h-12 pb-4 opacity-30">
                <div class="w-1 bg-white h-4 rounded-full animate-bounce"></div>
                <div class="w-1 bg-white h-8 rounded-full animate-bounce [animation-delay:-0.2s]"></div>
                <div class="w-1 bg-white h-6 rounded-full animate-bounce [animation-delay:-0.4s]"></div>
                <div class="w-1 bg-white h-10 rounded-full animate-bounce [animation-delay:-0.1s]"></div>
                <div class="w-1 bg-white h-5 rounded-full animate-bounce [animation-delay:-0.3s]"></div>
                <div class="w-1 bg-white h-8 rounded-full animate-bounce [animation-delay:-0.5s]"></div>
            </div>
        </div>

        <p class="mt-6 text-center text-white/20 text-[10px] font-medium tracking-[0.5em] uppercase">
            Music is the shorthand of emotion.
        </p>
    </div>

</body>
</html>