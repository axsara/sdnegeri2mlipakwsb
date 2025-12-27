@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-12">

        {{-- Judul Halaman --}}
        <section class="text-center mb-12">
            <h1 class="text-4xl font-bold text-purple-700 mb-3">
                Fasilitas SD Negeri 2 Mlipak
            </h1>
            <p class="text-gray-600 max-w-2xl mx-auto" data-aos="fade-up">
                SD Negeri 2 Mlipak menyediakan fasilitas yang memadai untuk mendukung proses belajar mengajar
                agar siswa dapat berkembang secara optimal.
            </p>
        </section>

        {{-- Grid Fasilitas --}}
        <section class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6">
            @foreach ($fasilitas as $item)
                <div data-aos="zoom-in"
                    class="bg-white shadow-lg rounded-xl overflow-hidden hover:scale-[1.03] transition-all">
                    <div class="overflow-hidden">
                        <img src="{{ asset('storage/' . $item->gambar) }}"
                            class="w-full h-48 object-cover transition-transform duration-500 ease-in-out hover:scale-110">
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg" style="color:#5244B8">{{ $item->nama }}</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $item->deskripsi }}
                        </p>
                    </div>
                </div>
            @endforeach
        </section>
    </div>
@endsection
