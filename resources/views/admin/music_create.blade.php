<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Upload Music - MyMusic Admin</title>
    <style>
        body, html { height: 100%; overflow: hidden; margin: 0; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .custom-input {
            background: rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            appearance: none;
        }
        .custom-input:focus {
            border-color: #ff00cc;
            background: rgba(0, 0, 0, 0.25);
            box-shadow: 0 0 15px rgba(255, 0, 204, 0.2);
        }
        /* Style untuk dropdown agar panahnya putih */
        select.custom-input {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 1rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }
    </style>
</head>
<body class="bg-gradient-to-tr from-[#00d2ff] via-[#9d50bb] to-[#ff00cc] text-white font-sans h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-4xl h-full max-h-[800px] glass-panel rounded-[3.5rem] shadow-2xl flex flex-col overflow-hidden relative">
        
        <header class="px-12 py-8 flex justify-between items-center border-b border-white/20 bg-white/5 relative z-10">
            <div>
                <h1 class="text-3xl font-black tracking-tighter uppercase italic leading-none text-white">Upload <span class="text-pink-300">Track</span></h1>
                <p class="text-[10px] font-black text-white/60 tracking-[0.4em] uppercase mt-1">New Music Submission</p>
            </div>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 group-hover:-translate-x-1 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Back
            </a>
        </header>

        <main class="flex-1 overflow-y-auto p-12 relative z-10">
            <form action="{{ route('music.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @csrf

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Song Title</label>
                        <input type="text" name="title" placeholder="What's the track name?" 
                            class="w-full custom-input p-4 rounded-2xl outline-none text-white placeholder:text-white/20" required>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Artist / Band</label>
                        <input type="text" name="artist" placeholder="Who's the singer?" 
                            class="w-full custom-input p-4 rounded-2xl outline-none text-white placeholder:text-white/20" required>
                    </div>

                   <div class="space-y-2">
    <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Select Genre</label>
    <select name="genre" class="w-full custom-input p-4 rounded-2xl outline-none text-white cursor-pointer">
        <option value="Pop" {{ (isset($music) && $music->genre == 'Pop') ? 'selected' : '' }} class="bg-[#9d50bb]">Pop</option>
        <option value="Indie" {{ (isset($music) && $music->genre == 'Indie') ? 'selected' : '' }} class="bg-[#9d50bb]">Indie</option>
        <option value="R&B" {{ (isset($music) && $music->genre == 'R&B') ? 'selected' : '' }} class="bg-[#9d50bb]">R&B</option>
        <option value="Reggae" {{ (isset($music) && $music->genre == 'Reggae') ? 'selected' : '' }} class="bg-[#9d50bb]">Reggae</option>
        <option value="Jazz" {{ (isset($music) && $music->genre == 'Jazz') ? 'selected' : '' }} class="bg-[#9d50bb]">Jazz</option>
        <option value="Rock" {{ (isset($music) && $music->genre == 'Rock') ? 'selected' : '' }} class="bg-[#9d50bb]">Rock</option>
    </select>
</div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Audio File (MP3)</label>
                        <div class="relative h-28 group">
                            <input type="file" name="music_file" id="audio-input" accept="audio/mp3" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required>
                            <div id="audio-box" class="w-full h-full bg-white/5 border-2 border-dashed border-white/20 rounded-2xl flex flex-col items-center justify-center transition-all group-hover:border-pink-400">
                                <svg id="audio-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-white/40 mb-1 group-hover:text-pink-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-2.048-2.048l.377-1.32A2.25 2.25 0 0115 15V12M9 18l10.5-3m-10.5 6L9 9M9 9l3.9-3.6a2.25 2.25 0 013.06 0l3.9 3.6M9 9H4.5a2.25 2.25 0 110-4.5h15a2.25 2.25 0 110 4.5H9z" />
                                </svg>
                                <p id="audio-text" class="text-[10px] font-bold text-white/40 uppercase tracking-widest px-4 text-center">Click to select MP3</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-white uppercase tracking-[0.2em] ml-2">Cover Artwork</label>
                        <div class="relative h-44 group">
                            <input type="file" name="cover_image" id="image-input" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div id="image-preview-container" class="absolute inset-0 rounded-2xl bg-cover bg-center opacity-0 transition-opacity duration-300"></div>
                            
                            <div id="image-box" class="w-full h-full bg-white/5 border-2 border-dashed border-white/20 rounded-2xl flex flex-col items-center justify-center transition-all group-hover:border-blue-400 relative z-0">
                                <svg id="image-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-white/40 mb-1 group-hover:text-blue-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                                <p id="image-text" class="text-[10px] font-bold text-white/40 uppercase tracking-widest">Select Image Art</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-2 pt-4">
                    <button type="submit" class="w-full bg-white text-purple-700 hover:bg-pink-50 active:scale-95 py-5 rounded-3xl font-black uppercase tracking-[0.3em] text-xs shadow-2xl transition-all flex items-center justify-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                        </svg>
                        Upload to MyMusic
                    </button>
                </div>
            </form>
        </main>
    </div>

    <script>
        // Preview Audio
        const audioInput = document.getElementById('audio-input');
        const audioBox = document.getElementById('audio-box');
        const audioText = document.getElementById('audio-text');
        
        audioInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                audioBox.classList.replace('border-white/20', 'border-pink-400');
                audioBox.style.backgroundColor = "rgba(236, 72, 153, 0.1)";
                audioText.innerText = "Selected: " + this.files[0].name;
                audioText.classList.replace('text-white/40', 'text-pink-300');
            }
        });

        // Preview Image
        const imageInput = document.getElementById('image-input');
        const imageBox = document.getElementById('image-box');
        const imageText = document.getElementById('image-text');
        const imagePreview = document.getElementById('image-preview-container');
        const imageIcon = document.getElementById('image-icon');

        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.style.backgroundImage = `url(${e.target.result})`;
                    imagePreview.classList.replace('opacity-0', 'opacity-100');
                    imageBox.classList.replace('bg-white/5', 'bg-black/40');
                    imageIcon.classList.add('hidden');
                    imageText.innerText = "Change Image Art";
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>

</body>
</html>