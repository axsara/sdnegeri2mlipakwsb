@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center h-screen"
        style="background-image: url('{{ asset('images/background/bgawal.jpg') }}');">

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative z-10 flex flex-col items-center justify-center h-full text-white text-center px-6"
            data-aos="fade-up">

            <h1 class="text-4xl sm:text-5xl font-bold mb-4">
                Selamat Datang di SD Negeri 2 Mlipak
            </h1>
            <p class="max-w-2xl text-lg sm:text-xl mb-6">
                Sekolah unggulan di Wonosobo yang berkomitmen memberikan pendidikan terbaik bagi generasi masa depan.
            </p>

            <a href="{{ route('profile') }}" class=" hover:bg-green-700 px-6 py-3 rounded-lg font-semibold transition"
                style="background-color: #6757D0">
                Lihat Profil Sekolah
            </a>
        </div>
    </section>

    {{-- SAMBUTAN KEPALA SEKOLAH --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 px-6">
            <div data-aos="fade-right">
                <img src="/images/karyawan/kartunguru.jpg" class="rounded-2xl shadow-lg object-cover">
            </div>

            <div class="flex flex-col justify-center" data-aos="fade-left">
                <h2 class="text-3xl font-bold mb-4" style="color: #6757D0">Sambutan Kepala Sekolah</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Assalamualaikum Warahmatullahi Wabarakatuh.
                    Kami di SD Negeri 2 Mlipak berusaha menciptakan lingkungan belajar yang aman, nyaman,
                    dan menyenangkan bagi seluruh peserta didik.
                </p>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Dengan dukungan guru-guru profesional dan fasilitas memadai, kami yakin dapat
                    membantu siswa meraih prestasi akademik maupun karakter.
                </p>
                <p class="font-bold" style="color: #6757D0">
                    — Ibu Dwi Ariani,S.Pd.,MM.Pd
                    <span class="text-gray-500 text-sm">Kepala Sekolah</span>
                </p>
            </div>

        </div>
    </section>

    {{-- PROGRAM UNGGULAN --}}
    <section class="py-16">
        <h2 class="text-center text-3xl font-bold mb-10" style="color: #6757D0" data-aos="fade-down">
            Program Unggulan Sekolah
        </h2>

        <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6">

            <div class="bg-white shadow-lg rounded-xl p-6 text-center hover:scale-[1.03] transition" data-aos="zoom-in">
                <i class="fa-solid fa-book-open-reader text-4xl mb-3" style="color: #6757D0"></i>
                <h3 class="font-bold text-lg " style="color: #6757D0">Program Literasi</h3>
                <p class="text-gray-600 text-sm mt-2">
                    Membiasakan budaya membaca setiap hari untuk meningkatkan kemampuan literasi.
                </p>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6 text-center hover:scale-[1.03] transition" data-aos="zoom-in"
                data-aos-delay="100">
                <i class="fa-solid fa-person-hiking text-4xl mb-3" style="color: #6757D0"></i>
                <h3 class="font-bold text-lg " style="color: #6757D0">Pramuka</h3>
                <p class="text-gray-600 text-sm mt-2">
                    Melatih kemandirian, kedisiplinan, dan kerja sama melalui kegiatan pramuka.
                </p>
            </div>

            <div class="bg-white shadow-lg rounded-xl p-6 text-center hover:scale-[1.03] transition" data-aos="zoom-in"
                data-aos-delay="200">
                <i class="fa-solid fa-futbol text-4xl mb-3" style="color: #6757D0"></i>
                <h3 class="font-bold text-lg " style="color: #6757D0">Olahraga</h3>
                <p class="text-gray-600 text-sm mt-2">
                    Kegiatan olahraga rutin untuk mengembangkan bakat siswa.
                </p>
            </div>

        </div>
    </section>

    <!-- SECTION KARYAWAN / GURU -->
    <section class="max-w-7xl mx-auto mt-16 px-6">
        <h2 class="text-3xl font-bold mb-6" style="color: #6757D0" data-aos="fade-up">
            Tenaga Pendidik & Karyawan
        </h2>

        <div class="relative">

            <!-- Tombol Kiri -->
            <button id="btn-prev"
                class="absolute left-0 top-1/2 -translate-y-1/2 
                    text-white p-3 rounded-full shadow-lg z-20"
                style="background-color: #6757D0">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <!-- Container Slider -->
            <div id="slider-guru" class="flex space-x-6 overflow-x-auto scrollbar-hide scroll-smooth pb-4 px-2"
                data-aos="fade-up">


                <!-- ITEM GURU -->
                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3" alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Supangat</h3>
                    <p class="text-sm text-gray-600">Komite Sekolah</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3" alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Erlin Widiyanti,S.Pd</h3>
                    <p class="text-sm text-gray-600">Sekretaris & Guru Kelas V</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3" alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Yekti Fajar Hutami,S.Pd</h3>
                    <p class="text-sm text-gray-600">Bendahara & Guru Kelas IV</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3" alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Sutoyo,S.Pd</h3>
                    <p class="text-sm text-gray-600">Guru Kelas II</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3" alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Oktafina Anggun,S.Pd</h3>
                    <p class="text-sm text-gray-600">Guru Kelas III</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3" alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Dwi Ristianinrum,S.Pd</h3>
                    <p class="text-sm text-gray-600">Guru Kelas VI</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                        alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Tri Maida Subiyanti,S.Pd</h3>
                    <p class="text-sm text-gray-600">Guru Mapel PAI</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                        alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Ervi Niarsyi,S.Pd</h3>
                    <p class="text-sm text-gray-600">Guru Mapel B. Inggris</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                        alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">M. Sukma Galih Aji</h3>
                    <p class="text-sm text-gray-600">Guru Mapel PJOK</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                        alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Prativi Alam Yullindar</h3>
                    <p class="text-sm text-gray-600">Admin Perpustakaan & Operator </p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                        alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Karlina Rahma Cahyani</h3>
                    <p class="text-sm text-gray-600">Petugas Perpustakaan</p>
                </div>

                <div
                    class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                    <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                        alt="Guru">
                    <h3 class="text-lg font-semibold text-gray-800">Haryono</h3>
                    <p class="text-sm text-gray-600">Penjaga Sekolah</p>
                </div>
            </div>

            <button id="btn-next"
                class="absolute right-0 top-1/2 -translate-y-1/2 
                   bg-unguGelap text-white p-3 rounded-full shadow-lg z-20">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

        </div>
    </section>

    {{-- FASILITAS SEKOLAH --}}
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-10" style="color: #6757D0" data-aos="fade-down">
                Fasilitas Sekolah
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse ($fasilitas as $item)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden
                            hover:shadow-2xl transition-all duration-300"
                        data-aos="zoom-in">

                        {{-- Gambar --}}
                        <div class="overflow-hidden group">
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}"
                                class="w-full h-48 object-cover
                                    transition-transform duration-700
                                    group-hover:scale-110">
                        </div>

                        {{-- Konten --}}
                        <div class="p-5">
                            <h3 class="text-lg font-bold mb-2" style="color: #6757D0">
                                {{ $item->nama }}
                            </h3>

                            <p class="text-gray-600 text-sm">
                                {{ Str::limit(strip_tags($item->deskripsi), 100) }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 col-span-3">
                        Data fasilitas belum tersedia.
                    </p>
                @endforelse

            </div>

            {{-- Tombol --}}
            <div class="text-center mt-12">
                <a href="{{ route('fasilitas') }}"
                    class="inline-block px-8 py-3 rounded-lg font-semibold text-white
                      hover:opacity-90 transition"
                    style="background-color: #6757D0">
                    Lihat Semua Fasilitas
                </a>
            </div>

        </div>
    </section>


    {{-- BERITA TERBARU --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-10" style="color: #6757D0">
                Berita Terbaru
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                @foreach ($beritas as $item)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden">

                        <!-- Gambar -->
                        <a href="{{ route('berita.detail', $item->id) }}">
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}"
                                class="w-full h-44 object-cover">
                        </a>

                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                                <a href="{{ route('berita.detail', $item->id) }}"
                                    class="hover:text-purple-600 transition">
                                    {{ Str::limit($item->judul, 55) }}
                                </a>
                            </h3>

                            <p class="text-sm text-gray-500 mb-3">
                                {{ $item->tanggal ? $item->tanggal->format('d M Y') : '' }}
                            </p>

                            <p class="text-gray-600 text-sm">
                                {{ Str::limit(strip_tags($item->isi), 90) }}
                            </p>

                            <div class="mt-4">
                                <a href="{{ route('berita.detail', $item->id) }}"
                                    class="text-purple-600 hover:underline text-sm font-semibold">
                                    Baca selengkapnya →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            {{-- Tombol Lihat Semua Berita --}}
            <div class="text-center mt-10">
                <a href="{{ route('berita') }}" class="px-6 py-3 rounded-lg font-semibold text-white"
                    style="background-color: #6757D0">
                    Lihat Semua Berita
                </a>
            </div>

        </div>
    </section>


    {{-- GALERI --}}
    <section class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-6">

            <h2 class="text-3xl font-bold text-center mb-10" style="color: #6757D0" data-aos="fade-down">
                Galeri Kegiatan SD Negeri 2 Mlipak
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse($galeris as $galeri)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden
                            hover:shadow-2xl transition-all duration-300"
                        data-aos="zoom-in">

                        {{-- Gambar --}}
                        <div class="overflow-hidden group">
                            <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}"
                                class="w-full h-56 object-cover
                                    transition-transform duration-700
                                    group-hover:scale-110">
                        </div>

                        {{-- Judul --}}
                        <div class="p-4 text-center">
                            <h3 class="font-bold text-lg" style="color: #5244B8">
                                {{ $galeri->judul }}
                            </h3>
                        </div>

                    </div>
                @empty
                    <p class="text-gray-500 col-span-3 text-center">
                        Belum ada galeri.
                    </p>
                @endforelse

            </div>

            {{-- Tombol Lihat Semua Galeri --}}
            <div class="text-center mt-12">
                <a href="{{ route('galeri.public') }}"
                    class="inline-block px-8 py-3 rounded-lg font-semibold text-white
                      hover:opacity-90 transition"
                    style="background-color: #6757D0">
                    Lihat Semua Galeri
                </a>
            </div>

        </div>
    </section>



    {{-- CTA --}}
    <section class="py-16 text-center">
        <h2 class="text-3xl font-bold  mb-4" style="color: #6757D0" data-aos="fade-up">
            Siap Bergabung dengan SD Negeri 2 Mlipak?
        </h2>

        <p class="text-gray-600 max-w-2xl mx-auto mb-6" data-aos="fade-up">
            Hubungi kami untuk informasi pendaftaran, kegiatan sekolah, dan pelayanan lainnya.
        </p>

        <a href="{{ route('kontak') }}"
            class=" hover:bg-unguGelap px-8 py-3 rounded-lg text-white font-semibold transition"
            style="background-color: #6757D0" data-aos="zoom-in">
            Hubungi Kami
        </a>
    </section>
@endsection
