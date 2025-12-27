<header class="text-white p-4 bg-[#6757D0]">
    <div class="container mx-auto flex justify-between items-center">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
            <img src="{{ asset('images/Logo_SD.png') }}" class="h-12 w-auto">
            <span class="text-xl font-bold">SD Negeri 2 Mlipak - Admin</span>
        </a>

        <nav class="hidden md:flex space-x-4 items-center">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
            <a href="{{ route('admin.berita.index') }}" class="nav-link">Kelola Berita</a>
            <a href="{{ route('admin.galeri.index') }}" class="nav-link">Kelola Galeri</a>
            <a href="{{ route('admin.kontak.index') }}" class="nav-link">Pesan Masuk</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-300 hover:text-white">Logout</button>
            </form>
        </nav>
    </div>
</header>
