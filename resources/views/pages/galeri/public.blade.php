@extends('layouts.app')

@section('content')
    <section class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-6">

            <h1 class="text-3xl font-bold text-center text-purple-700 mb-10">
                Galeri Kegiatan SD Negeri 2 Mlipak
            </h1>

            @if ($galeris->count() == 0)
                <p class="text-center text-gray-500">Belum ada galeri.</p>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach ($galeris as $galeri)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden"
                        data-aos="fade-up">

                        <!-- Gambar -->
                        <div class="overflow-hidden">
                            <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}"
                                class="w-full h-56 object-cover hover:scale-105 transition duration-500">
                        </div>

                        <!-- Judul -->
                        <div class="p-4 text-center">
                            <h3 class="font-semibold text-lg text-gray-800">{{ $galeri->judul }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>
@endsection
