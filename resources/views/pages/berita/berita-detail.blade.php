@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-6 py-10">

        <h1 class="text-3xl font-bold text-gray-800 mb-4 text-center">
            {{ $berita->judul }}
        </h1>

        <p class="text-sm text-gray-500 mb-4">
            {{ $berita->tanggal ? $berita->tanggal->format('d M Y') : '' }}
        </p>

        <div class="w-full flex justify-center mb-6">
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}"
                class="rounded-lg shadow max-w-sm w-full object-cover">
        </div>


        <div class="text-gray-800 leading-relaxed prose max-w-none text-center">
            {!! $berita->isi !!}
        </div>

    </div>
@endsection
