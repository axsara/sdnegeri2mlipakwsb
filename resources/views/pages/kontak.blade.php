@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-12">

        {{-- Judul Halaman --}}
        <section class="text-center mb-12">
            <h1 class="text-4xl font-bold text-purple-700 mb-3">
                Kontak SD Negeri 2 Mlipak
            </h1>
            <p class="text-gray-600 max-w-2xl mx-auto" data-aos="fade-up">
                Hubungi kami untuk informasi lebih lanjut mengenai kegiatan dan layanan sekolah.
            </p>
        </section>


        {{-- Informasi Kontak + Maps --}}
        <section class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 px-6 mb-12">

            {{-- Informasi Sekolah --}}
            <div class="bg-white shadow-lg rounded-xl p-6" data-aos="fade-right">
                <h3 class="text-xl font-bold  mb-4 text-purple-700">Informasi Sekolah</h3>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start">
                        <i class="fa-solid fa-location-dot text-red-700 mr-2 mt-1"></i>
                        <span>
                            SD Negeri 2 Mlipak <br>
                            JVFW+HRR, Kasiran, Mlipak,
                            Wonosobo, Wonosobo Regency,
                            Central Java 56312
                        </span>
                    </li>
                    <li class="flex items-center">
                        <i class="fa-solid fa-envelope  mr-2 text-purple-700"></i>
                        <a href="mailto:sd2mlipak@sekolah.sch.id" class="hover:underline text-gray-700">
                            sd2mlipak@sekolah.sch.id
                        </a>
                    </li>
                    <li class="flex items-center">
                        <i class="fa-brands fa-whatsapp text-green-600 mr-2"></i>
                        <a href="https://wa.me/6281234567890" target="_blank" class="hover:underline">
                            +62 812-3456-7890
                        </a>
                    </li>
                    <li class="flex items-center">
                        <i class="fa-brands fa-telegram text-blue-600 mr-2"></i>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fa-brands fa-instagram text-pink-500 mr-2"></i>
                        <a href="https://www.instagram.com/sdnegeri2mlipakwsb/" target="_blank" class="hover:underline">
                            @sdnegeri2mlipakwsb
                        </a>
                    </li>
                </ul>

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 border border-green-300 rounded-lg">
                        <strong>{{ session('success') }}</strong>
                    </div>
                @endif

                <form action="{{ route('kontak.store') }}" method="POST">
                </form>
            </div>


            {{-- Google Maps --}}
            <div class="rounded-xl overflow-hidden shadow-lg" data-aos="fade-left">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d494.6003184065136!2d109.89680912393473!3d-7.3760141900966785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7aa153e380c8d5%3A0x8434021e3c58a7c1!2sSD%20Negeri%202%20Mlipak!5e0!3m2!1sen!2sid!4v1763736444422!5m2!1sen!2sid"
                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

        </section>


        {{-- Form Kontak --}}
        <section class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl p-8" data-aos="fade-up">
            <h3 class="text-2xl font-bold  mb-4 text-purple-700">Kirim Pesan</h3>

            <form action="{{ route('kontak.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-semibold text-black">Nama Lengkap</label>
                    <input type="text" name="nama" class="w-full p-3 border rounded-lg" placeholder="Masukkan Nama"
                        required>
                </div>

                <div>
                    <label class="block font-semibold text-black">Email</label>
                    <input type="email" name="email" class="w-full p-3 border rounded-lg" placeholder="Masukkan Email"
                        required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold text-black">No HP</label>
                    <input type="text" name="hp" class="w-full border p-2 rounded" placeholder="Masukkan Nomor HP"
                        required>
                </div>

                <div>
                    <label class="block font-semibold text-black">Pesan</label>
                    <textarea name="pesan" rows="5" class="w-full p-3 border rounded-lg" placeholder="Tuliskan Pesan" required></textarea>
                </div>

                <button class=" text-white px-6 py-3 rounded-lg hover:bg-unguGelap transition"
                    style="background-color: #6757D0">
                    Kirim Pesan
                </button>
            </form>
        </section>

    </div>
@endsection
