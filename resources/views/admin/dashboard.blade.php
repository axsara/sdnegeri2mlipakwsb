@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold text-purple-700 mb-8 text-center">Dashboard Admin</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Kartu Berita -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Total Berita</h2>
                    <p class="text-4xl font-bold text-green-600">{{ $totalBerita }}</p>
                </div>
                <a href="{{ route('admin.berita.index') }}"
                    class="mt-4 inline-block bg-green-700 text-white py-2 px-4 rounded-lg hover:bg-green-800">
                    Kelola Berita
                </a>

            </div>

            <!-- Kartu Galeri -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Total Galeri</h2>
                    <p class="text-4xl font-bold text-blue-600">{{ $totalGaleri }}</p>
                </div>
                <a href="{{ route('admin.galeri.index') }}"
                    class="mt-4 inline-block bg-blue-700 text-white py-2 px-4 rounded-lg hover:bg-blue-800">
                    Kelola Galeri
                </a>
            </div>

            <!-- Kartu Fasilitas -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Total Fasilitas</h2>
                    <p class="text-4xl font-bold text-purple-600">{{ $totalFasilitas }}</p>
                </div>

                <a href="{{ route('admin.fasilitas.index') }}"
                    class="mt-4 inline-block bg-purple-700 text-white py-2 px-4 rounded-lg hover:bg-purple-800">
                    Kelola Fasilitas
                </a>
            </div>

            <!-- Kartu Kontak -->
            <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Pesan Masuk</h2>
                    <p class="text-4xl font-bold text-red-600">{{ $totalKontak }}</p>
                </div>
                <a href="{{ route('admin.kontak.index') }}"
                    class="mt-4 inline-block bg-red-700 text-white py-2 px-4 rounded-lg hover:bg-red-800">
                    Lihat Pesan
                </a>
            </div>

        </div>
    </div>
@endsection
