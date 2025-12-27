<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;
use App\Models\Berita;
use App\Models\Fasilitas;

class HomeController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->take(6)->get();
        $beritas = Berita::latest()->take(3)->get();
        $fasilitas  = Fasilitas::latest()->take(6)->get();

        return view('pages.home', compact('beritas', 'galeris', 'fasilitas'));
    }
}
