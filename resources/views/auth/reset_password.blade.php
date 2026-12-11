@extends('component.layout')

@section('content')
    <div
        class="min-h-screen bg-nature-50 flex items-start justify-center pt-32 pb-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <!-- Dekorasi Background -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-earth opacity-10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-nature-700 opacity-5 blur-3xl"></div>

        <div
            class="max-w-md w-full space-y-8 bg-white p-10 rounded-3xl shadow-2xl relative z-10 border border-gray-100 smooth-shadow animate__animated animate__fadeInUp">

            <div class="text-center">
                <div class="mx-auto w-16 h-16 bg-nature-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-lock-open text-3xl text-nature-700"></i>
                </div>
                <h2 class="text-center text-3xl font-serif font-bold text-nature-900 tracking-tight">
                    Reset Kata Sandi
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Masukkan kata sandi baru Anda untuk melanjutkan.
                </p>
            </div>

            {{-- Tampilkan error jika ada --}}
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

            <form class="mt-8 space-y-6" action="{{ route('password.reset') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                
                <div class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-envelope text-gray-400"></i>
                            </div>
                            <input id="email" name="email" type="email" required value="{{ old('email', $email ?? '') }}"
                                class="appearance-none rounded-xl relative block w-full pl-10 px-3 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-nature-500 focus:border-nature-500 focus:z-10 sm:text-sm transition-colors @error('email') border-red-500 @enderror"
                                placeholder="nama@email.com">
                        </div>
                        @error('email')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi Baru</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input id="password" name="password" type="password" required
                                class="appearance-none rounded-xl relative block w-full pl-10 px-3 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-nature-500 focus:border-nature-500 focus:z-10 sm:text-sm transition-colors @error('password') border-red-500 @enderror"
                                placeholder="Minimal 8 karakter">
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter</p>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-gray-400"></i>
                            </div>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                class="appearance-none rounded-xl relative block w-full pl-10 px-3 py-3 border border-gray-300 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-nature-500 focus:border-nature-500 focus:z-10 sm:text-sm transition-colors @error('password_confirmation') border-red-500 @enderror"
                                placeholder="Ketik ulang kata sandi baru">
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <button type="submit"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-nature-700 hover:bg-earth hover:text-nature-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-nature-500 transition-all shadow-md transform hover:-translate-y-0.5">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i
                                class="fa-solid fa-check-circle text-nature-500 group-hover:text-nature-800 transition-colors"></i>
                        </span>
                        Reset Kata Sandi
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Ingat kata sandinya sekarang?
                    <a href="{{ route('login') }}"
                        class="font-medium text-nature-700 hover:text-nature-900 transition-colors">
                        Login di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
