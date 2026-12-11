<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Pendakian Gunung Lawu</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/logo2.png') }}" type="image/png">

    <!-- Google Fonts untuk nuansa elegan dan alam -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <!-- Konfigurasi Tema Warna Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nature: {
                            50: '#f4f7f4',
                            100: '#e3ebe3',
                            200: '#c7d9c8',
                            300: '#9ebf9f',
                            400: '#729f74',
                            500: '#518253',
                            600: '#3c673e',
                            700: '#325234',
                            800: '#2a422c',
                            900: '#233625',
                        },
                        earth: '#eab308' // Warna aksen kuning senja/emas
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #fcfdfc;
        }

        .bg-hero-overlay {
            background: linear-gradient(to bottom, rgba(35, 54, 37, 0.4), rgba(26, 46, 28, 0.85));
        }

        .timeline-line::before {
            content: '';
            position: absolute;
            left: 24px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #c7d9c8;
            z-index: 0;
        }

        @media (max-width: 768px) {
            .timeline-line::before {
                left: 16px;
            }
        }

        .smooth-shadow {
            box-shadow: 0 10px 40px -10px rgba(50, 82, 52, 0.15);
        }
    </style>
</head>

<body
    class="font-sans text-gray-700 antialiased selection:bg-nature-300 selection:text-nature-900 flex flex-col min-h-screen overflow-x-hidden">

    @include('component.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-nature-900 border-t-4 border-earth pt-12 pb-6 mt-auto">
        <div class="container mx-auto px-6 max-w-6xl">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- Kolom 1: Tentang -->
                <div>
                    <h4 class="font-serif text-2xl text-white font-bold mb-4 flex items-center gap-2">
                        <img src="{{ asset('assets/images/logo2.png') }}" alt="Logo Gunung Lawu"
                            class="h-8 w-auto grayscale brightness-200">
                        <span>GN. LAWU</span>
                    </h4>
                    <p class="text-nature-200 text-sm leading-relaxed mb-6">
                        Sistem Pendaftaran Pendakian Gunung Lawu via Cemoro Kandang online untuk mempermudah perizinan
                        dan pendataan secara digital.
                    </p>
                    <div class="flex gap-4">
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-nature-800 flex items-center justify-center text-earth hover:bg-earth hover:text-nature-900 transition-colors shadow-sm"><i
                                class="fa-brands fa-instagram"></i></a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-nature-800 flex items-center justify-center text-earth hover:bg-earth hover:text-nature-900 transition-colors shadow-sm"><i
                                class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-nature-800 flex items-center justify-center text-earth hover:bg-earth hover:text-nature-900 transition-colors shadow-sm"><i
                                class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Kolom 2: Tautan Cepat -->
                <div>
                    <h5 class="text-white font-bold mb-5 uppercase tracking-wider text-sm">Tautan Navigasi</h5>
                    <ul class="space-y-3 text-sm text-nature-200">
                        <li><a href="/" class="hover:text-earth transition-colors flex items-center"><i
                                    class="fa-solid fa-chevron-right text-[10px] mr-2 text-earth"></i> Beranda Utama</a>
                        </li>
                        <li><a href="/login" class="hover:text-earth transition-colors flex items-center"><i
                                    class="fa-solid fa-chevron-right text-[10px] mr-2 text-earth"></i> Masuk Akun</a>
                        </li>
                        <li><a href="/register" class="hover:text-earth transition-colors flex items-center"><i
                                    class="fa-solid fa-chevron-right text-[10px] mr-2 text-earth"></i> Registrasi
                                Pendaki</a></li>
                        <li><a href="{{ route('bookings.create') }}"
                                class="hover:text-earth transition-colors flex items-center"><i
                                    class="fa-solid fa-chevron-right text-[10px] mr-2 text-earth"></i> Booking Tiket</a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Kontak -->
                <div>
                    <h5 class="text-white font-bold mb-5 uppercase tracking-wider text-sm">Pusat Informasi</h5>
                    <ul class="space-y-4 text-sm text-nature-200">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-earth"></i>
                            <span class="leading-relaxed">Basecamp Cemoro Kandang,<br>Gondosuli,
                                Tawangmangu,<br>Karanganyar, Jawa Tengah</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-earth"></i>
                            <span>+62 812-3456-7890 (WA)</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-earth"></i>
                            <span>info@gununglawu.co.id</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Copyright -->
            <div
                class="border-t border-nature-800 mt-12 pt-6 flex flex-col md:flex-row justify-between items-center text-sm text-nature-400 gap-4">
                <p>&copy; {{ date('Y') }} Taman Nasional Gunung Lawu. Hak Cipta Dilindungi.</p>
                <div class="flex gap-4">
                    <a href="#" class="hover:text-nature-200 transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-nature-200 transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Preloader -->
    <div id="preloader"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-nature-50 transition-opacity duration-500">
        <div class="text-center">
            <i class="fa-solid fa-mountain text-5xl text-nature-600 animate-bounce"></i>
            <p class="mt-4 text-nature-800 font-serif font-bold tracking-widest">MEMUAT...</p>
        </div>
    </div>

    <!-- Back to top -->
    <a href="#"
        class="fixed bottom-8 right-8 bg-nature-600 text-white w-12 h-12 rounded-full flex items-center justify-center shadow-lg hover:bg-nature-800 transition-all opacity-0 invisible z-40"
        id="backToTop">
        <i class="fa-solid fa-chevron-up"></i>
    </a>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Preloader
        window.addEventListener('load', function () {
            const preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.opacity = '0';
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }
        });

        // Back to Top functionality
        const backToTopBtn = document.getElementById('backToTop');
        if (backToTopBtn) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    backToTopBtn.classList.remove('opacity-0', 'invisible');
                    backToTopBtn.classList.add('opacity-100', 'visible');
                } else {
                    backToTopBtn.classList.add('opacity-0', 'invisible');
                    backToTopBtn.classList.remove('opacity-100', 'visible');
                }
            });

            backToTopBtn.addEventListener('click', (e) => {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    </script>
</body>

</html>