@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow mt-10">

        <h2 class="text-2xl font-bold text-purple-700 mb-6">Edit Foto Galeri</h2>

        <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div>
                <label class="font-semibold">Judul Foto</label>
                <input type="text" name="judul" value="{{ $galeri->judul }}" required
                    class="w-full mt-1 p-3 border rounded-lg">
            </div>

            {{-- Gambar Lama --}}
            <div>
                <label class="font-semibold">Foto Saat Ini</label>
                @if ($galeri->gambar)
                    <img src="{{ asset('storage/' . $galeri->gambar) }}" class="w-32 h-32 object-cover rounded mb-4 mt-2"
                        alt="{{ $galeri->judul }}">
                @endif
            </div>

            {{-- Upload Gambar Baru --}}
            <div>
                <label class="font-semibold">Upload Foto Baru (optional)</label>
                <input type="file" name="gambar" accept="image/*" class="mt-1">
            </div>

            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg shadow transition">
                Update Data
            </button>
        </form>
    </div>
@endsection
