@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto py-10">

        <h1 class="text-2xl font-bold mb-6 text-center text-purple-700">Edit Fasilitas</h1>

        <form action="{{ route('admin.fasilitas.update', $fasilitas) }}" method="POST" enctype="multipart/form-data"
            class="bg-white p-6 rounded shadow">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1">Nama</label>
                <input type="text" name="nama" value="{{ $fasilitas->nama }}" class="border w-full p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Deskripsi</label>
                <textarea name="deskripsi" class="border w-full p-2 rounded" rows="4">{{ $fasilitas->deskripsi }}</textarea>
            </div>

            @if ($fasilitas->gambar)
                <img src="{{ asset('storage/' . $fasilitas->gambar) }}" class="h-40 mb-3">
            @endif

            <div class="mb-4">
                <label class="block mb-1">Ganti Foto</label>
                <input type="file" name="gambar">
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded">
                Update
            </button>
        </form>

    </div>
@endsection
