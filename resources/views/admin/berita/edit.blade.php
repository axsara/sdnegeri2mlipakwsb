@extends('layouts.admin')

@section('content')
    <div class="p-6 max-w-3xl mx-auto">
        <h2 class="text-2xl font-bold mb-4 text-purple-700">Edit Berita</h2>

        <form action="{{ route('admin.berita.update', $beritum->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Judul</label>
                <input type="text" name="judul" class="w-full border rounded px-3 py-2"
                    value="{{ old('judul', $beritum->judul) }}">
                @error('judul')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Isi Berita</label>
                <textarea name="isi" rows="6" class="w-full border rounded px-3 py-2">{{ old('isi', $beritum->isi) }}</textarea>
                @error('isi')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Gambar Saat Ini</label>
                @if ($beritum->gambar)
                    <img src="{{ asset('storage/berita/' . $beritum->gambar) }}" class="w-48 mb-2">
                @else
                    <p class="text-gray-500">Belum ada gambar</p>
                @endif
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Ganti Gambar (Opsional)</label>
                <input type="file" name="gambar" class="w-full">
                @error('gambar')
                    <span class="text-red-600 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Update
            </button>
            <a href="{{ route('admin.berita.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
        </form>
    </div>
@endsection
