@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto py-10">

        <h1 class="text-2xl font-bold mb-6 text-purple-700">Tambah Fasilitas</h1>

        <form action="{{ route('admin.fasilitas.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white p-6 rounded shadow">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Nama Fasilitas</label>
                <input type="text" name="nama" class="border w-full p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="border w-full p-2 rounded" rows="4" required></textarea>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Foto</label>
                <input type="file" name="gambar">
            </div>

            <div class="flex gap-3">
                <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>

                <a href="{{ route('admin.fasilitas.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">
                    Kembali
                </a>
            </div>
        </form>

    </div>
@endsection
