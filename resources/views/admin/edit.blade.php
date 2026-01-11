<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Edit Music - Admin MyMusic</title>
    <style>
        body, html { height: 100%; overflow: hidden; margin: 0; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .custom-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        .custom-input:focus {
            border-color: #00d2ff;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(0, 210, 255, 0.3);
        }
    </style>
</head>
<body class="bg-gradient-to-tr from-[#00d2ff] via-[#9d50bb] to-[#ff00cc] text-white font-sans h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-4xl glass-panel rounded-[3.5rem] shadow-2xl flex flex-col overflow-hidden relative">
        
        <header class="px-12 py-8 flex justify-between items-center border-b border-white/20 bg-white/10 relative z-10">
            <div>
                <h1 class="text-3xl font-black tracking-tighter uppercase italic leading-none text-white">Edit <span class="text-blue-200">Music</span></h1>
                <p class="text-[10px] font-black text-white/70 tracking-[0.4em] uppercase mt-1">Update Track Information</p>
            </div>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 bg-white/20 hover:bg-white/30 border border-white/30 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 group-hover:-translate-x-1 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Cancel
            </a>
        </header>

        <main class="flex-1 overflow-y-auto p-12 relative z-10">
            <form action="{{ route('music.update', $music->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Song Title</label>
                        <input type="text" name="title" value="{{ $music->title }}" 
                            class="w-full custom-input p-4 rounded-2xl outline-none text-white placeholder:text-white/30" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Artist Name</label>
                        <input type="text" name="artist" value="{{ $music->artist }}" 
                            class="w-full custom-input p-4 rounded-2xl outline-none text-white placeholder:text-white/30" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Genre</label>
                            <input type="text" name="genre" value="{{ $music->genre }}" 
                                class="w-full custom-input p-4 rounded-2xl outline-none text-white placeholder:text-white/30">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Release Year</label>
                            <input type="number" name="year" value="{{ $music->year }}" 
                                class="w-full custom-input p-4 rounded-2xl outline-none text-white placeholder:text-white/30">
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Update Audio (Optional)</label>
                        <div class="relative h-28 group">
                            <input type="file" name="music_file" accept="audio/mp3" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="w-full h-full bg-white/10 border-2 border-dashed border-white/30 rounded-2xl flex flex-col items-center justify-center group-hover:bg-white/20 group-hover:border-blue-300 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white/50 mb-1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
                                </svg>
                                <p class="text-[9px] font-bold text-white/50 uppercase tracking-widest italic">Biarkan kosong jika tidak diubah</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Update Cover Art</label>
                        <div class="flex gap-4">
                            <img src="{{ asset('storage/'.$music->cover_path) }}" class="w-28 h-28 rounded-2xl object-cover border-2 border-white/20 shadow-lg">
                            <div class="relative flex-1 group">
                                <input type="file" name="cover_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="w-full h-full bg-white/10 border-2 border-dashed border-white/30 rounded-2xl flex flex-col items-center justify-center group-hover:bg-white/20 group-hover:border-pink-300 transition-all text-center p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white/50 mb-1">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                    <p class="text-[9px] font-bold text-white/50 uppercase">Ganti Gambar</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 pt-4">
                    <button type="submit" class="w-full bg-white text-indigo-700 hover:bg-blue-50 py-5 rounded-2xl font-black uppercase tracking-[0.4em] text-sm shadow-xl transition-all flex items-center justify-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        Update Track Data
                    </button>
                </div>
            </form>
        </main>
    </div>

</body>
</html>