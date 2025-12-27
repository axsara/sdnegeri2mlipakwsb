@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 py-12">

        {{-- Hero Section --}}
        <section class="text-center mb-12">
            <h1 class="text-4xl font-bold text-purple-700 mb-3">Profil SD Negeri 2 Mlipak</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">
                SD Negeri 2 Mlipak berkomitmen mencetak generasi cerdas, berakhlak mulia, dan berwawasan luas
                melalui pendidikan yang berkualitas dan berkarakter.
            </p>
        </section>

        {{-- Sejarah Sekolah --}}
        <section class="max-w-5xl mx-auto bg-white shadow-md rounded-2xl p-8 mb-12">
            <h2 class="text-2xl font-semibold text-purple-700 mb-4 border-b-2 border-green-300 inline-block">Sejarah Sekolah
            </h2>
            <p class="text-gray-700 leading-relaxed">
                SD Negeri 2 Mlipak berdiri sejak tahun 1985 di Desa Mlipak, Kecamatan Wonosobo.
                Seiring perkembangan waktu, sekolah ini terus berbenah dalam sarana dan prasarana
                untuk menunjang proses pembelajaran yang optimal.
                Saat ini, SD Negeri 2 Mlipak telah menjadi salah satu sekolah dasar unggulan
                di wilayah Wonosobo dengan berbagai prestasi akademik dan non-akademik.
            </p>
        </section>

        {{-- Visi Misi Sekolah --}}
        <section class="max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-2 gap-8 mb-12">
            <div
                class="bg-purple-700 text-white rounded-2xl shadow-lg p-6 hover:scale-[1.02] transition-transform duration-300">
                <h3 class="text-xl font-bold mb-3">Visi</h3>
                <p class="text-gray-100">
                    “Mewujudkan peserta didik yang beriman, berprestasi, berkarakter,
                    dan peduli terhadap lingkungan.”
                </p>
            </div>

            <div
                class="bg-purple-600 text-white rounded-2xl shadow-lg p-6 hover:scale-[1.02] transition-transform duration-300">
                <h3 class="text-xl font-bold mb-3">Misi</h3>
                <ul class="list-disc list-inside space-y-1 text-gray-100">
                    <li>Menanamkan keimanan, ketaqwaan, dan akhlakul karimah.</li>
                    <li>Meningkatkan mutu pendidikan berbasis karakter.</li>
                    <li>Mendorong prestasi akademik dan non-akademik siswa.</li>
                    <li>Menanamkan nilai cinta lingkungan dan gotong royong.</li>
                </ul>
            </div>
        </section>

        {{-- Struktur Organisasi Guru --}}
        <section class="max-w-7xl mx-auto mt-16 px-6">
            <h2 class="text-3xl font-bold text-purple-700 mb-6" data-aos="fade-up">
                Tenaga Pendidik & Karyawan
            </h2>

            <div class="relative">

                <!-- Tombol Kiri -->
                <button id="btn-prev"
                    class="absolute left-0 top-1/2 -translate-y-1/2 
                       bg-purple-700 text-white p-3 rounded-full shadow-lg z-20">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <!-- Container Slider -->
                <div id="slider-guru" class="flex space-x-6 overflow-x-auto scroll-smooth pb-4 px-2" data-aos="fade-up"
                    style="scroll-behavior: smooth;">

                    <!-- ITEM GURU -->
                    <div
                        class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                        <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                            alt="Guru">
                        <h3 class="text-lg font-semibold text-gray-800">Dwi Ariani,S.Pd.,MM.Pd</h3>
                        <p class="text-sm text-gray-600">Kepala Sekolah</p>
                    </div>

                    <div
                        class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                        <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                            alt="Guru">
                        <h3 class="text-lg font-semibold text-gray-800">Supangat</h3>
                        <p class="text-sm text-gray-600">Komite Sekolah</p>
                    </div>

                    <div
                        class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                        <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                            alt="Guru">
                        <h3 class="text-lg font-semibold text-gray-800">Erlin Widiyanti,S.Pd</h3>
                        <p class="text-sm text-gray-600">Sekretaris & Guru Kelas V</p>
                    </div>

                    <div
                        class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                        <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                            alt="Guru">
                        <h3 class="text-lg font-semibold text-gray-800">Yekti Fajar Hutami,S.Pd</h3>
                        <p class="text-sm text-gray-600">Bendahara & Guru Kelas IV</p>
                    </div>

                    <div
                        class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                        <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                            alt="Guru">
                        <h3 class="text-lg font-semibold text-gray-800">Sutoyo,S.Pd</h3>
                        <p class="text-sm text-gray-600">Guru Kelas II</p>
                    </div>

                    <div
                        class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                        <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                            alt="Guru">
                        <h3 class="text-lg font-semibold text-gray-800">Oktafina Anggun,S.Pd</h3>
                        <p class="text-sm text-gray-600">Guru Kelas III</p>
                    </div>

                    <div
                        class="min-w-[260px] bg-white shadow-lg rounded-xl min-h-[280px] p-4 flex flex-col items-center justify-center text-center">
                        <img src="/images/karyawan/kartunguru.jpg" class="w-32 h-32 object-contain mx-auto mb-3"
                            alt="Guru">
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
                       bg-purple-700 text-white p-3 rounded-full shadow-lg z-20">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>
        </section>
    </div>
@endsection
