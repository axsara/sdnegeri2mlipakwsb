@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-12">

        {{-- Judul Halaman --}}
        <section class="text-center mb-12">
            <h1 class="text-4xl font-bold text-purple-700 mb-3" data-aos="fade-down">
                Program & Kegiatan SD Negeri 2 Mlipak
            </h1>
            <p class="text-gray-600 max-w-2xl mx-auto" data-aos="fade-up">
                Berbagai kegiatan dan program unggulan kami dirancang untuk menumbuhkan potensi siswa secara akademik maupun
                karakter.
            </p>
        </section>

        {{-- Daftar Program Sekolah --}}
        <section class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6">

            {{-- Kartu 1 --}}
            <div data-aos="zoom-in"
                class="bg-white rounded-2xl shadow-lg p-6 hover:scale-[1.03] transition-transform duration-300">
                <div class="text-purple-600 text-4xl mb-3 text-center">
                    <i class="fa-solid fa-book-open-reader"></i>
                </div>
                <h3 class="text-xl font-semibold text-purple-700 mb-2 text-center">Program Literasi Sekolah</h3>
                <p class="text-gray-600 text-sm text-center">
                    Membiasakan siswa membaca setiap hari untuk meningkatkan minat baca dan kemampuan memahami teks.
                </p>
            </div>

            {{-- Kartu 2 --}}
            <div data-aos="zoom-in" data-aos-delay="100"
                class="bg-white rounded-2xl shadow-lg p-6 hover:scale-[1.03] transition-transform duration-300">
                <div class="text-purple-600 text-4xl mb-3 text-center">
                    <i class="fa-solid fa-person-hiking"></i>
                </div>
                <h3 class="text-xl font-semibold text-purple-700 mb-2 text-center">Kegiatan Pramuka</h3>
                <p class="text-gray-600 text-sm text-center">
                    Melatih kedisiplinan, kemandirian, dan kerja sama antar siswa melalui kegiatan kepramukaan.
                </p>
            </div>

            {{-- Kartu 3 --}}
            <div data-aos="zoom-in" data-aos-delay="200"
                class="bg-white rounded-2xl shadow-lg p-6 hover:scale-[1.03] transition-transform duration-300">
                <div class="text-purple-600 text-4xl mb-3 text-center">
                    <i class="fa-solid fa-futbol"></i>
                </div>
                <h3 class="text-xl font-semibold text-purple-700 mb-2 text-center">Ekstrakurikuler Olahraga</h3>
                <p class="text-gray-600 text-sm text-center">
                    Mengembangkan bakat dan minat siswa dalam bidang olahraga seperti futsal, voli, dan senam.
                </p>
            </div>

            {{-- Kartu 4 --}}
            <div data-aos="zoom-in" data-aos-delay="300"
                class="bg-white rounded-2xl shadow-lg p-6 hover:scale-[1.03] transition-transform duration-300">
                <div class="text-purple-600 text-4xl mb-3 text-center">
                    <i class="fa-solid fa-palette"></i>
                </div>
                <h3 class="text-xl font-semibold text-purple-700 mb-2 text-center">Seni & Budaya</h3>
                <p class="text-gray-600 text-sm text-center">
                    Menyalurkan kreativitas siswa dalam bidang seni tari, musik, dan melukis untuk melestarikan budaya
                    lokal.
                </p>
            </div>

            {{-- Kartu 5 --}}
            <div data-aos="zoom-in" data-aos-delay="400"
                class="bg-white rounded-2xl shadow-lg p-6 hover:scale-[1.03] transition-transform duration-300">
                <div class="text-purple-600 text-4xl mb-3 text-center">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <h3 class="text-xl font-semibold text-purple-700 mb-2 text-center">Sekolah Adiwiyata</h3>
                <p class="text-gray-600 text-sm text-center">
                    Program sekolah ramah lingkungan yang melibatkan siswa dalam kegiatan penghijauan dan kebersihan.
                </p>
            </div>

            {{-- Kartu 6 --}}
            <div data-aos="zoom-in" data-aos-delay="500"
                class="bg-white rounded-2xl shadow-lg p-6 hover:scale-[1.03] transition-transform duration-300">
                <div class="text-purple-600 text-4xl mb-3 text-center">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <h3 class="text-xl font-semibold text-purple-700 mb-2 text-center">Program Karakter & Religi</h3>
                <p class="text-gray-600 text-sm text-center">
                    Pembinaan akhlak dan kegiatan keagamaan rutin untuk membentuk karakter beriman dan bertanggung jawab.
                </p>
            </div>

        </section>
    </div>
@endsection
