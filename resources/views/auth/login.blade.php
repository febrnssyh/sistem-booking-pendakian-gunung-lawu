@extends('component.layout')

@section('content')
    <div
        class="min-h-screen bg-nature-50 flex items-start justify-center pt-32 pb-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Dekorasi Background Latar Belakang Cokelat -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-earth opacity-10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-nature-700 opacity-5 blur-3xl"></div>

        <div
            class="max-w-md w-full space-y-8 bg-white p-10 rounded-3xl shadow-2xl relative z-10 border border-gray-100 smooth-shadow animate__animated animate__fadeInUp">

            <div class="text-center">
                <div class="mx-auto w-16 h-16 bg-nature-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-user-lock text-3xl text-nature-700"></i>
                </div>
                <h2 class="text-center text-3xl font-serif font-bold text-nature-900 tracking-tight">
                    Selamat Datang
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Halo, Pendaki! Silakan masuk ke akun Anda.
                </p>
            </div>

            {{-- Tampilkan pesan sukses jika ada --}}
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md flex items-start mt-4">
                    <div class="flex-shrink-0">
                        <i class="fa-solid fa-circle-check text-green-500 mt-0.5"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            {{-- Tampilkan error jika login gagal --}}
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md mt-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-red-500 mt-0.5"></i>
                        </div>
                        <div class="ml-3">
                            <ul class="list-disc pl-5 text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-envelope text-gray-400"></i>
                            </div>
                            <input id="email" name="email" type="email" required value="{{ old('email') }}"
                                class="appearance-none rounded-xl relative block w-full pl-10 px-3 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-nature-500 focus:border-nature-500 focus:z-10 sm:text-sm transition-colors"
                                placeholder="nama@email.com">
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                            
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input id="password" name="password" type="password" required
                                class="appearance-none rounded-xl relative block w-full pl-10 px-3 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-nature-500 focus:border-nature-500 focus:z-10 sm:text-sm transition-colors"
                                placeholder="Masukkan password Anda">
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-nature-700 hover:bg-earth hover:text-nature-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-nature-500 transition-all shadow-md transform hover:-translate-y-0.5">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i
                                class="fa-solid fa-arrow-right-to-bracket text-nature-500 group-hover:text-nature-800 transition-colors"></i>
                        </span>
                        Masuk Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">
                            Atau
                        </span>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3">
                    <a href="/register"
                        class="w-full flex justify-center py-2.5 px-4 border border-gray-300 rounded-xl shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Daftar Akun Baru
                    </a>
                    <a href="/"
                        class="w-full flex justify-center py-2.5 px-4 border border-gray-300 rounded-xl shadow-sm bg-gray-50 text-sm font-medium text-gray-700 hover:bg-gray-100 transition-colors">
                        Kembali Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection