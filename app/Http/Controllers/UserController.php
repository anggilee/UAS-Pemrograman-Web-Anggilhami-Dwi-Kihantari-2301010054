<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search');

    $musics = \App\Models\Music::when($search, function ($query, $search) {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('artist', 'like', "%{$search}%");
    })->latest()->get();

    return view('user.index', compact('musics'));
}
}