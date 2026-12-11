<!-- resources/views/component/navbar.blade.php -->
<nav class="fixed top-0 w-full z-50 transition-all duration-300" id="navbar">
    <div class="container mx-auto px-6 py-4">
        <div class="flex justify-between items-center">

            <!-- Logo / Brand -->
            <a href="/" class="flex items-center gap-2 group">
                <img src="{{ asset('assets/images/logo2.png') }}" alt="Logo Gunung Lawu"
                    class="h-10 w-auto group-hover:scale-105 transition-transform drop-shadow-md">
                <span
                    class="text-white font-serif font-bold text-2xl tracking-wide group-hover:text-nature-100 transition-colors hidden sm:block drop-shadow-md">
                    Gunung Lawu
                </span>
            </a>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-white focus:outline-none" id="mobile-menu-btn">
                <i class="fa-solid fa-bars text-2xl"></i>
            </button>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ url('/#home') }}"
                    class="text-white hover:text-earth font-medium transition-colors text-sm uppercase tracking-wider {{ Request::is('/') ? 'text-earth' : '' }}">Home</a>
                <a href="{{ url('/#infolawu') }}"
                    class="text-white hover:text-earth font-medium transition-colors text-sm uppercase tracking-wider">Info</a>
                <a href="{{ url('/#about') }}"
                    class="text-white hover:text-earth font-medium transition-colors text-sm uppercase tracking-wider">About</a>
                <a href="{{ url('/#tutorial') }}"
                    class="text-white hover:text-earth font-medium transition-colors text-sm uppercase tracking-wider">Tutorial</a>

                @auth
                    <!-- Khusus User Login -->
                    <a href="{{ route('riwayatPendaftaran') }}"
                        class="text-white hover:text-earth font-medium transition-colors text-sm uppercase tracking-wider flex items-center gap-2 {{ Request::is('riwayatPendaftaran*') ? 'text-earth' : '' }}">
                        <i class="fas fa-wallet"></i> Riwayat Pesanan
                    </a>

                    <div class="relative group ml-4">
                        <button
                            class="flex items-center gap-2 text-white bg-white/10 px-4 py-2 rounded-full hover:bg-white/20 transition-all border border-white/20">
                            <i class="fas fa-user-circle text-lg"></i>
                            <span class="font-medium truncate max-w-[100px]">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs ml-1"></i>
                        </button>

                        <!-- Dropdown -->
                        <div
                            class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right scale-95 group-hover:scale-100 border border-gray-100">
                            <a href="{{ route('profil.saya') }}"
                                class="block px-4 py-3 text-sm text-gray-700 hover:bg-nature-50 hover:text-nature-700 transition-colors">
                                <i class="fas fa-user mr-2 text-nature-500"></i> Profil Saya
                            </a>
                            <div class="border-t border-gray-100"></div>
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="block px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </a>
                        </div>
                    </div>

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <!-- Khusus Tamu -->
                    <div class="flex items-center gap-3 ml-4">
                        <a href="/login"
                            class="text-white font-medium hover:text-earth transition-colors px-3 py-2 text-sm">Masuk</a>
                        <a href="/register"
                            class="bg-earth text-nature-900 px-5 py-2 rounded-full font-bold text-sm hover:bg-yellow-400 transition-all shadow-lg transform hover:-translate-y-0.5">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div class="md:hidden hidden bg-nature-800 mt-4 rounded-xl overflow-hidden shadow-2xl border border-nature-700"
            id="mobile-menu-panel">
            <div class="flex flex-col px-4 py-3 space-y-2">
                <a href="{{ url('/#home') }}"
                    class="text-white hover:text-earth px-3 py-2 rounded-lg hover:bg-white/10 transition-colors">Home</a>
                <a href="{{ url('/#infolawu') }}"
                    class="text-white hover:text-earth px-3 py-2 rounded-lg hover:bg-white/10 transition-colors">Info</a>
                <a href="{{ url('/#about') }}"
                    class="text-white hover:text-earth px-3 py-2 rounded-lg hover:bg-white/10 transition-colors">About</a>
                <a href="{{ url('/#tutorial') }}"
                    class="text-white hover:text-earth px-3 py-2 rounded-lg hover:bg-white/10 transition-colors">Tutorial</a>

                @auth
                    <hr class="border-nature-600 my-2">
                    <a href="{{ route('riwayatPendaftaran') }}"
                        class="text-white hover:text-earth px-3 py-2 rounded-lg hover:bg-white/10 transition-colors flex items-center gap-2">
                        <i class="fas fa-wallet text-nature-300"></i> Pembayaran
                    </a>
                    <a href="{{ route('profil.saya') }}"
                        class="text-white hover:text-earth px-3 py-2 rounded-lg hover:bg-white/10 transition-colors flex items-center gap-2">
                        <i class="fas fa-user-circle text-nature-300"></i> Profil Saya
                    </a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="text-red-400 hover:text-red-300 px-3 py-2 rounded-lg hover:bg-white/10 transition-colors flex items-center gap-2 mt-2">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                @else
                    <hr class="border-nature-600 my-2">
                    <div class="flex flex-col gap-2 mt-2 pb-2">
                        <a href="/login"
                            class="text-white bg-white/10 px-4 py-2 text-center rounded-lg hover:bg-white/20 transition-colors">Masuk</a>
                        <a href="/register"
                            class="bg-earth text-nature-900 px-4 py-2 text-center rounded-lg font-bold hover:bg-yellow-400 transition-colors">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
    // Scrolled Navbar Effect
    window.addEventListener('scroll', function () {
        const navbar = document.getElementById('navbar');
        // Jika scroll lebih dari 50px, tambahkan background
        // Jika tidak biarkan transparent (tapi ini berlaku jika navbar ada di atas background gambar hero)
        // Karena navbar ini digunakan di halaman lain yang bukan hero, kita akan selalu beri background 
        // jika halamannya BUKAN home, atau bisa kita setel di sini:
        const isHomePage = window.location.pathname === '/' || window.location.pathname === '';

        if (window.scrollY > 50) {
            navbar.classList.add('bg-nature-900', 'shadow-lg');
            navbar.classList.remove('bg-transparent', 'py-4');
            navbar.classList.add('py-2');
        } else {
            if (isHomePage) {
                navbar.classList.remove('bg-nature-900', 'shadow-lg', 'py-2');
                navbar.classList.add('bg-transparent', 'py-4');
            } else {
                navbar.classList.add('bg-nature-900', 'shadow-lg');
                navbar.classList.remove('py-4');
            }
        }
    });

    // Jalankan sekali saat load untuk halaman selain home
    window.addEventListener('load', function () {
        const navbar = document.getElementById('navbar');
        const isHomePage = window.location.pathname === '/' || window.location.pathname === '';
        if (!isHomePage && window.scrollY <= 50) {
            navbar.classList.add('bg-nature-900', 'shadow-lg');
        }
    });

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenuPanel = document.getElementById('mobile-menu-panel');

    if (mobileMenuBtn && mobileMenuPanel) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenuPanel.classList.toggle('hidden');
        });
    }
</script>