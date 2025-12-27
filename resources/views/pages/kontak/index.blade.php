@extends('layouts.app')

@section('content')
    <h2 class="text-4xl font-bold text-purple-700 mb-3">Pesan dari Pengunjung</h2>

    @foreach ($kontaks as $item)
        <div class="bg-white p-4 shadow rounded mb-3">
            <h3 class="font-semibold">
                {{ $item->nama }}
                <span class="text-gray-500">({{ $item->email }})</span>
            </h3>
            <p class="mt-2">{{ $item->pesan }}</p>

            <form action="{{ route('kontak.destroy', $item->id) }}" method="POST" class="mt-3">
                @csrf
                @method('DELETE')
                <button class="bg-red-600 text-white px-3 py-1 rounded">
                    Hapus
                </button>
            </form>
        </div>
    @endforeach
@endsection
