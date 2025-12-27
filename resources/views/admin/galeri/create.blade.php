@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow mt-10">

        <h2 class="text-2xl font-bold text-purple-700 mb-6">Tambah Foto Galeri</h2>

        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="font-semibold">Judul Foto</label>
                <input type="text" name="judul" required class="w-full mt-1 p-3 border rounded-lg">
            </div>

            <div>
                <label class="font-semibold">Upload Foto</label>
                <input type="file" name="gambar" accept="image/*" required class="mt-1">
            </div>

            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg shadow transition">
                Simpan
            </button>
        </form>
    </div>
@endsection
