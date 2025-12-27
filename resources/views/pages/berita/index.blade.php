@extends('layouts.app')

@section('content')
    <!-- WRAPPER -->
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- JUDUL UTAMA (Nama Perusahaan / Berita Terbaru) -->
        <h1 class="text-4xl font-bold text-center text-purple-700 mb-12">
            Berita Terbaru
        </h1>

        <!-- GRID BERITA / 3 KOLOM -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            @foreach ($beritas as $item)
                <div class="border rounded-xl bg-white shadow-sm hover:shadow-lg transition p-5">

                    <!-- GAMBAR -->
                    <div class="flex justify-center mb-3">
                        <a href="{{ route('berita.detail', $item->id) }}">
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                class="w-full h-44 object-cover rounded-lg">
                        </a>
                    </div>

                    <!-- JUDUL -->
                    <h2 class="text-lg font-semibold text-gray-800 text-center mb-2">
                        <a href="{{ route('berita.detail', $item->id) }}" class="hover:text-purple-600 transition">
                            {{ Str::limit($item->judul, 60) }}
                        </a>
                    </h2>

                    <!-- ISI SINGKAT -->
                    <p class="text-gray-600 text-sm mb-4 text-center">
                        {{ Str::limit(strip_tags($item->konten), 100) }}
                    </p>

                    <!-- TOMBOL BACA SELENGKAPNYA -->
                    <div class="text-center">
                        <a href="{{ route('berita.detail', $item->id) }}"
                            class="text-purple-600 font-semibold text-sm hover:underline">
                            Baca Selengkapnya →
                        </a>
                    </div>

                </div>
            @endforeach

        </div>

        <!-- PAGINATION -->
        <div class="mt-10">
            {{ $beritas->links() }}
        </div>

    </div>
@endsection
