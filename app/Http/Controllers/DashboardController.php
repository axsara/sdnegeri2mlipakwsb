<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Kontak;
use App\Models\Fasilitas;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBerita = Berita::count();
        $totalGaleri = Galeri::count();
        $totalKontak = Kontak::count();
        $totalFasilitas  = Fasilitas::count();

        return view('admin.dashboard', compact('totalBerita', 'totalGaleri', 'totalKontak', 'totalFasilitas'));
    }
}
