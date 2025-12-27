<header class="text-white p-4 bg-[#6757D0] relative z-50">
    <div class="container mx-auto flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-3 shrink-0">
            <img src="{{ asset('images/Logo_SD.png') }}" alt="Logo SD 2 Mlipak" class="h-12 w-auto">
            <span class="text-xl font-bold tracking-wide">SD Negeri 2 Mlipak</span>
        </a>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex space-x-4 items-center">
            <a href="{{ route('home') }}" class="nav-link">Beranda</a>
            <a href="{{ route('profile') }}" class="nav-link">Profile</a>
            <a href="{{ route('program') }}" class="nav-link">Program</a>
            <a href="{{ route('fasilitas') }}" class="nav-link">Fasilitas</a>
            <a href="{{ route('berita') }}" class="nav-link">Berita</a>
            <a href="{{ route('galeri.public') }}" class="nav-link">Galeri</a>
            <a href="{{ route('kontak') }}" class="nav-link">Kontak</a>

            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="font-semibold">Dashboard</a>
                    <a href="{{ route('admin.fasilitas.index') }}" class="font-semibold">Kelola Fasilitas</a>
                    <a href="{{ route('admin.berita.index') }}" class="font-semibold">Kelola Berita</a>
                    <a href="{{ route('admin.galeri.index') }}" class="font-semibold">Kelola Galeri</a>
                    <a href="{{ route('admin.kontak.index') }}" class="font-semibold">Pesan Masuk</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="ml-4 bg-red-500 px-3 py-1 rounded text-white">
                        Logout
                    </button>
                </form>
            @endauth
        </nav>

        <!-- Hamburger (Mobile) -->
        <div class="md:hidden relative">
            <button id="hamburger" class="focus:outline-none z-10 relative">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>

            <nav id="mobileMenu"
                class="hidden absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded shadow-lg flex flex-col p-2">

                <a href="{{ route('home') }}" class="nav-link block px-3 py-2 hover:bg-gray-100 rounded">Beranda</a>
                <a href="{{ route('profile') }}" class="nav-link block px-3 py-2 hover:bg-gray-100 rounded">Profil</a>
                <a href="{{ route('program') }}" class="nav-link block px-3 py-2 hover:bg-gray-100 rounded">Program</a>
                <a href="{{ route('fasilitas') }}"
                    class="nav-link block px-3 py-2 hover:bg-gray-100 rounded">Fasilitas</a>
                <a href="{{ route('berita') }}" class="nav-link block px-3 py-2 hover:bg-gray-100 rounded">Berita</a>
                <a href="{{ route('galeri.public') }}"
                    class="nav-link block px-3 py-2 hover:bg-gray-100 rounded">Galeri</a>
                <a href="{{ route('kontak') }}" class="nav-link block px-3 py-2 hover:bg-gray-100 rounded">Kontak</a>

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        <a href="{{ route('admin.fasilitas.index') }}">Kelola Fasilitas</a>
                        <a href="{{ route('admin.berita.index') }}">Kelola Berita</a>
                        <a href="{{ route('admin.galeri.index') }}">Kelola Galeri</a>
                        <a href="{{ route('admin.kontak.index') }}">Pesan Masuk</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 px-3 py-1 rounded text-white">Logout</button>
                    </form>
                @endauth


            </nav>
        </div>
    </div>
</header>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const hamburger = document.getElementById("hamburger");
        const mobileMenu = document.getElementById("mobileMenu");
        hamburger.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    });
</script>
