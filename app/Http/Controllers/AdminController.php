<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Music;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // 1. Menampilkan Halaman Dashboard (Daftar Lagu)
    public function index()
    {
        $musics = Music::all();
        return view('admin.dashboard', compact('musics'));
    }

    // 2. Menampilkan Form Upload Lagu Baru
    public function create()
    {
        // Pastikan nama file view sesuai (tadi kita pakai admin.music_create)
        return view('admin.music_create');
    }

    // 3. Memproses Simpan Lagu Baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'artist' => 'required',
            'music_file' => 'required|mimes:mp3|max:20480',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $music = new Music();
        $music->title = $request->title;
        $music->artist = $request->artist;
        $music->genre = $request->genre;
        $music->year = $request->year;

        if ($request->hasFile('music_file')) {
            $music->file_path = $request->file('music_file')->store('songs', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $music->cover_path = $request->file('cover_image')->store('covers', 'public');
        }

        $music->save();

        return redirect()->route('admin.dashboard')->with('success', 'Lagu berhasil ditambahkan!');
    }

    // 4. FUNGSI YANG TADI HILANG: Menampilkan Halaman Edit
    public function edit($id)
    {
        $music = Music::findOrFail($id);
        return view('admin.edit', compact('music'));
    }

    // 5. Memproses Update Data Lagu
    public function update(Request $request, $id)
    {
        $music = Music::findOrFail($id);
        
        // Update data teks
        $music->title = $request->title;
        $music->artist = $request->artist;
        $music->genre = $request->genre;
        $music->year = $request->year;

        // Cek jika ada file musik baru, hapus yang lama lalu simpan yang baru
        if ($request->hasFile('music_file')) {
            if($music->file_path) Storage::disk('public')->delete($music->file_path);
            $music->file_path = $request->file('music_file')->store('songs', 'public');
        }

        // Cek jika ada cover baru, hapus yang lama lalu simpan yang baru
        if ($request->hasFile('cover_image')) {
            if($music->cover_path) Storage::disk('public')->delete($music->cover_path);
            $music->cover_path = $request->file('cover_image')->store('covers', 'public');
        }

        $music->save();
        return redirect()->route('admin.dashboard')->with('success', 'Lagu berhasil diupdate!');
    }

    // 6. Menghapus Lagu
    public function destroy($id)
    {
        $music = Music::findOrFail($id);
        
        // Hapus file fisik dari storage agar tidak memenuhi server
        if($music->file_path) Storage::disk('public')->delete($music->file_path);
        if($music->cover_path) Storage::disk('public')->delete($music->cover_path);
        
        $music->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Lagu berhasil dihapus!');
    }
}