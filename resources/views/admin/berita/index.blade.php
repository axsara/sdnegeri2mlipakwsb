@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- Judul + Tombol -->
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold text-purple-700">Kelola Berita</h2>

            <a href="{{ route('admin.berita.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                + Tambah Berita
            </a>
        </div>

        <!-- Jika Data Kosong -->
        @if ($beritas->count() == 0)
            <div class="bg-white shadow rounded-lg p-6 text-center text-gray-500">
                Belum ada berita. Silakan tambah berita terlebih dahulu.
            </div>
        @endif

        <!-- LIST BERITA (Card Style Seperti Wireframe) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            @foreach ($beritas as $item)
                <div class="border rounded-xl bg-white shadow-md p-6 flex flex-col items-center">

                    <!-- GAMBAR DALAM KOTAK -->
                    @if ($item->gambar)
                        <div class="w-40 h-32 mb-4 border rounded-lg overflow-hidden flex items-center justify-center">
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                class="w-full h-full object-cover">
                        </div>
                    @endif

                    <!-- JUDUL DALAM KOTAK -->
                    <h3 class="text-xl font-semibold text-gray-800 mb-3 w-full text-center border py-2 rounded-lg">
                        {{ $item->judul }}
                    </h3>

                    <!-- TEKS / ISI DALAM KOTAK -->
                    <p class="text-gray-700 text-sm w-full text-center border py-3 rounded-lg">
                        {{ Str::limit(strip_tags($item->isi), 120) }}
                    </p>

                    <!-- TOMBOL-TOMBOL DALAM 1 BARIS -->
                    <div class="flex gap-3 mt-5">

                        <!-- Edit -->
                        <a href="{{ route('admin.berita.edit', $item->id) }}"
                            class=" text-black border py-1 px-4 rounded hover:bg-green-800 hover:text-white transition">
                            Edit
                        </a>

                        <!-- Hapus -->
                        <form action="{{ route('admin.berita.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button
                                class=" text-black border py-1 px-4 rounded hover:bg-red-500 hover:text-white transition">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            @endforeach

        </div>

    </div>
@endsection
