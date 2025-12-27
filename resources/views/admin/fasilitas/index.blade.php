@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- Judul + Tombol -->
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-purple-700">Kelola Fasilitas</h2>

            <a href="{{ route('admin.fasilitas.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                + Tambah Fasilitas
            </a>
        </div>

        <!-- Jika Data Kosong -->
        @if ($fasilitas->count() == 0)
            <div class="bg-white shadow rounded-lg p-6 text-center text-gray-500">
                Belum ada fasilitas. Silakan tambah fasilitas terlebih dahulu.
            </div>
        @endif

        <!-- Grid Fasilitas 3 kolom -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($fasilitas as $item)
                <div class="bg-white p-5 rounded-xl shadow hover:shadow-lg transition border text-center">

                    <!-- Foto -->
                    @if ($item->gambar)
                        <img src="{{ asset('storage/' . $item->gambar) }}"
                            class="w-40 h-40 mx-auto object-cover rounded-lg shadow mb-3" alt="{{ $item->nama }}">
                    @else
                        <div
                            class="w-40 h-40 mx-auto flex items-center justify-center rounded-lg border text-gray-400 mb-3">
                            Tidak ada foto
                        </div>
                    @endif

                    <!-- Nama Fasilitas -->
                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                        {{ $item->nama }}
                    </h3>

                    <!-- Deskripsi -->
                    <p class="text-sm text-gray-600 mb-4">
                        {{ Str::limit($item->deskripsi, 80) }}
                    </p>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-center gap-3">

                        <!-- Edit -->
                        <a href="{{ route('admin.fasilitas.edit', $item) }}"
                            class=" text-black border py-1 px-4 rounded hover:bg-green-800 hover:text-white transition">
                            Edit
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('admin.fasilitas.destroy', $item) }}" method="POST"
                            onsubmit="return confirm('Yakin hapus fasilitas ini?')">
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
