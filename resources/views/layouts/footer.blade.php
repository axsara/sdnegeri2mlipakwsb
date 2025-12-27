<footer class="bg-unguGelap text-white mt-10">
    <div class="container mx-auto py-10 px-6 grid grid-cols-1 sm:grid-cols-3 gap-8">

        <!-- Kolom 1: Info Sekolah -->
        <div>
            <h2 class="text-lg font-bold mb-3">SD Negeri 2 Mlipak Wonosobo</h2>
            <p class="text-sm text-gray-200 leading-relaxed">
                SD Negeri 2 Mlipak adalah sekolah dasar negeri yang berlokasi di Wonosobo.
                Kami berkomitmen memberikan pendidikan berkualitas dengan semangat belajar dan prestasi.
            </p>
        </div>

        <!-- Kolom 2: Navigasi Cepat -->
        <div>
            <h2 class="text-lg font-bold mb-3">Navigasi Cepat</h2>
            <ul class="space-y-2 text-sm text-gray-200">
                <li><a href="{{ route('home') }}" class="hover:underline">Beranda</a></li>
                <li><a href="{{ route('profile') }}" class="hover:underline">Profil</a></li>
                <li><a href="{{ route('program') }}" class="hover:underline">Program</a></li>
                <li><a href="{{ route('fasilitas') }}" class="hover:underline">Fasilitas</a></li>
                <li><a href="{{ route('berita') }}" class="hover:underline">Berita</a></li>
                <li><a href="{{ route('galeri.public') }}" class="hover:underline">Galeri</a></li>
                <li><a href="{{ route('kontak') }}" class="hover:underline">Kontak</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Kontak -->
        <div>
            <h2 class="text-lg font-bold mb-3">Hubungi Kami</h2>
            <ul class="text-sm text-gray-200 space-y-2">
                <li class="flex items-start">
                    <i class="fa-solid fa-location-dot mt-1 mr-2"></i>
                    <a href="https://www.google.com/maps?q=SD+Negeri+2+Mlipak" target="_blank"
                        class="leading-relaxed hover:underline">
                        <strong>SD Negeri 2 Mlipak</strong><br>
                        JVFW+HRR, Kasiran, Mlipak,<br>
                        Wonosobo, Wonosobo Regency,<br>
                        Central Java 56312
                    </a>
                </li>
                <li><i class="fa-solid fa-envelope mr-2"></i>
                    <a href="mailto:sd2mlipak@sekolah.sch.id" class="hover:underline text-white">
                        sd2mlipak@sekolah.sch.id
                    </a>
                </li>
                <li class="flex items-center">
                    <i class="fa-brands fa-whatsapp text-white mr-2"></i>
                    <a href="https://wa.me/6281234567890" target="_blank" class="hover:underline">
                        +62 812-3456-7890
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="bg-unguGelap py-3 text-center text-gray-300 text-sm">
        © {{ date('Y') }} SD Negeri 2 Mlipak. Semua Hak Dilindungi.
    </div>
</footer>
