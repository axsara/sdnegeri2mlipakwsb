@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-10">

        <h2 class="text-3xl font-bold text-purple-700 mb-6 text-center">
            Pesan dari Pengunjung
        </h2>

        <!-- TABEL -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <table class="min-w-full border-collapse">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Email</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">HP</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Pesan</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Tanggal</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kontaks as $item)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-700">{{ $item->nama }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->email }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->hp }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $item->pesan }}</td>

                            <!-- TANGGAL -->
                            <td class="px-4 py-3 text-gray-600">
                                {{ $item->created_at->format('d M Y, H:i') }}
                            </td>

                            <td class="px-4 py-3 text-center space-x-2">

                                <!-- Hapus -->
                                <form action="{{ route('admin.kontak.destroy', $item->id) }}" method="POST"
                                    class="inline-block" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-600 text-white p-2 rounded hover:bg-red-700">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m-7 0V5a2 2 0 012-2h2a2 2 0 012 2v2" />
                                        </svg>
                                    </button>

                                </form>

                                <!-- Balas -->
                                <button
                                    onclick="document.getElementById('balas-{{ $item->id }}').classList.toggle('hidden')"
                                    class="bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 8.25l7.5 4.5 7.5-4.5M3 8.25v7.5A2.25 2.25 0 005.25 18h13.5A2.25 2.25 0 0021 15.75v-7.5M3 8.25l7.5 4.5 7.5-4.5" />
                                    </svg>
                                </button>

                            </td>
                        </tr>

                        <!-- FORM BALAS -->
                        <tr id="balas-{{ $item->id }}" class="hidden bg-gray-50 border-b">
                            <td colspan="6" class="px-4 py-4">
                                <form action="{{ route('admin.kontak.balas', $item->id) }}" method="POST">
                                    @csrf
                                    <textarea name="balasan" rows="3" class="w-full border rounded p-3"
                                        placeholder="Tulis balasan untuk {{ $item->nama }}..." required></textarea>

                                    <button class="mt-2 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                        Kirim Balasan
                                    </button>
                                </form>
                                <p id="notif-{{ $item->id }}" class="text-green-600 font-semibold mt-2 hidden">
                                    ✔ Pesan terkirim
                                </p>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Belum ada pesan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
