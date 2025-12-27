@extends('layouts.app')

@section('content')
    <div class="p-6 max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold mb-4 text-purple-700">Tambah Berita</h2>

        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Judul</label>
                <input type="text" name="judul" class="w-full border rounded px-3 py-2" value="{{ old('judul') }}">
                @error('judul')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Isi Berita</label>
                <textarea name="isi" rows="6" class="w-full border rounded px-3 py-2">{{ old('isi') }}</textarea>
                @error('isi')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Gambar (Opsional)</label>
                <input type="file" name="gambar" class="w-full">
                @error('gambar')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('admin.berita.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
        </form>
    </div>
@endsection
