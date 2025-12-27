<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#3C1D74] p-4">

        <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-8 text-center">

            <!-- LOGO -->
            <img src="{{ asset('images/Logo_SD.png') }}" alt="Logo" class="w-28 mx-auto mb-4">

            <!-- Judul -->
            <h2 class="text-2xl font-bold text-gray-700 tracking-wide mb-1">
                SELAMAT DATANG
            </h2>
            <p class="text-sm text-black mb-6">
                Silahkan isi form login
            </p>

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @if ($errors->has('email'))
                    <div class="mb-4 rounded-md bg-red-100 border border-red-300 text-red-700 px-4 py-3 text-sm">
                        Email atau sandi salah
                    </div>
                @endif
                @csrf

                <!-- Email -->
                <div class="text-left mb-4">
                    <label class="font-semibold text-gray-600 text-sm">Email</label>
                    <input type="email" name="email"
                        class="w-full mt-1 border rounded-md px-3 py-2 text-sm focus:ring-purple-600 focus:border-purple-600"
                        placeholder="Masukkan Email">

                    @error('email')
                        <p class="text-red-600 text-xs mt-1">Email wajib diisi</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="text-left mb-6">
                    <label class="font-semibold text-gray-600 text-sm">Password</label>
                    <input type="password" name="password"
                        class="w-full mt-1 border rounded-md px-3 py-2 text-sm focus:ring-purple-600 focus:border-purple-600"
                        placeholder="Masukkan Password">

                    @error('password')
                        <p class="text-red-600 text-xs mt-1">Password wajib diisi</p>
                    @enderror
                </div>

                <!-- Tombol -->
                <div class="flex justify-between gap-3">

                    <!-- Kembali -->
                    <a href="/"
                        class="w-1/2 bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-md text-sm font-semibold">
                        Kembali
                    </a>

                    <!-- Login -->
                    <button type="submit"
                        class="w-1/2 bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-md text-sm font-semibold">
                        Login
                    </button>

                </div>
            </form>

        </div>
    </div>
</x-guest-layout>
