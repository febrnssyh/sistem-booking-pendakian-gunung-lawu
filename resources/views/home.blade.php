@extends('component.layout')

@section('content')
    <!-- ========================== HERO SECTION ========================== -->
    <header id="home" class="relative w-full h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Image (Gambar Gunung Asri) -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('assets/images/hero.jpg') }}" alt="Gunung Lawu"
                class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-hero-overlay z-10"></div>
        </div>

        <div class="container mx-auto px-6 relative z-20 mt-16">
            <div class="max-w-4xl mx-auto text-center">
                <p class="text-earth font-medium tracking-widest uppercase mb-4">
                    <i class="fa-solid fa-mountain mr-2"></i> Jalur Pendakian Resmi
                </p>
                <h1
                    class="font-serif text-4xl md:text-6xl lg:text-7xl text-white font-bold leading-tight mb-6 drop-shadow-lg">
                    Booking Online Pendakian <br>
                    <span class="text-nature-200 italic font-medium text-1xl md:text-5xl lg:text-6xl whitespace-nowrap">Gunung Lawu via Cemoro Kandang</span>
                </h1>
                <p class="text-gray-200 text-lg md:text-xl mb-10 max-w-2xl mx-auto">
                    Daftarkan rombonganmu secara online untuk proses yang lebih cepat. Cek ketersediaan kuota dan amankan tiket pendakianmu sekarang.
                </p>

                <div
                    class="flex flex-col sm:flex-row items-center justify-center gap-4">

                    @guest
                        <!-- Tampilan untuk user yang belum login -->
                        <a href="/login"
                            class="w-full sm:w-auto px-8 py-3.5 rounded-full bg-transparent border-2 border-white text-white font-semibold hover:bg-white hover:text-nature-900 transition-all duration-300 shadow-lg">
                            <i class="fa-solid fa-arrow-right-to-bracket mr-2"></i> Masuk Akun
                        </a>
                        <a href="/register"
                            class="w-full sm:w-auto px-8 py-3.5 rounded-full bg-earth text-nature-900 font-bold hover:bg-yellow-400 transition-all duration-300 shadow-lg transform hover:-translate-y-1">
                            <i class="fa-solid fa-user-plus mr-2"></i> Buat Akun Baru
                        </a>
                    @endguest

                    @auth
                        <!-- Tampilan untuk user yang sudah login -->
                        <a href="{{ route('bookings.create') }}"
                            class="w-full sm:w-auto px-8 py-4 rounded-full bg-nature-600 text-white font-bold hover:bg-nature-700 transition-all duration-300 shadow-lg transform hover:-translate-y-1 border border-nature-400">
                            <i class="fa-solid fa-person-hiking mr-2"></i> Booking Sekarang
                        </a>
                    @endauth

                </div>
            </div>
        </div>

        <!-- Scroll down indicator -->
        <a href="#infolawu"
            class="absolute bottom-10 left-1/2 transform -translate-x-1/2 text-white/70 hover:text-white z-20 transition-colors">
            <i class="fa-solid fa-chevron-down text-3xl"></i>
        </a>
    </header>

    <!-- ========================== INFORMASI SECTION ========================== -->
    <section id="infolawu" class="py-24 bg-nature-50 relative overflow-hidden">
        <!-- Dekorasi Daun -->
        <div class="absolute top-0 right-0 opacity-5 pointer-events-none">
            <i
                class="fa-solid fa-leaf text-[20rem] text-nature-800 -rotate-45 transform translate-x-24 -translate-y-24"></i>
        </div>

        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-nature-600 font-semibold tracking-wider uppercase text-sm">Pusat Informasi</span>
                <h2 class="font-serif text-3xl md:text-4xl text-nature-900 font-bold mt-2 mb-4">Berita & Pengumuman
                    Terbaru</h2>
                <p class="text-gray-600">Dapatkan update terkini seputar jalur pendakian, cuaca, dan kebijakan di kawasan Taman Nasional Gunung Lawu.
                </p>
                <div class="h-1 w-20 bg-earth mx-auto mt-6 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @forelse($news as $index => $item)
                <!-- Berita Item -->
                <div class="bg-white rounded-2xl overflow-hidden smooth-shadow group hover:-translate-y-2 transition-transform duration-300 {{ $index == 1 ? 'md:translate-y-8' : '' }}">
                    <div class="relative h-64 overflow-hidden">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400 group-hover:scale-110 transition-transform duration-500">
                                <i class="fa-solid fa-image text-4xl"></i>
                            </div>
                        @endif
                        
                        @php
                            $badgeColor = 'bg-white/90 text-nature-700';
                            $icon = 'fa-bullhorn';
                            if($item->type == 'Peringatan') {
                                $badgeColor = 'bg-white/90 text-earth';
                                $icon = 'fa-triangle-exclamation';
                            } elseif($item->type == 'Info Rute') {
                                $badgeColor = 'bg-white/90 text-blue-500';
                                $icon = 'fa-star';
                            }
                        @endphp
                        <div class="absolute top-4 left-4 {{ $badgeColor }} backdrop-blur px-3 py-1 rounded-full text-xs font-bold shadow">
                            <i class="fa-solid {{ $icon }} mr-1"></i> {{ $item->type }}
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="text-xs text-earth font-bold mb-2 uppercase tracking-wide">{{ \Carbon\Carbon::parse($item->published_date)->translatedFormat('d F Y') }}</div>
                        <h4 class="font-serif text-xl font-bold text-nature-900 mb-3 group-hover:text-nature-600 transition-colors">
                            {{ $item->title }}
                        </h4>
                        <p class="text-gray-600 text-sm leading-relaxed mb-4 line-clamp-3">
                            {{ Str::limit($item->content, 120) }}
                        </p>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-10 bg-white rounded-2xl border border-gray-100 shadow-sm">
                    <i class="fa-regular fa-newspaper text-5xl text-gray-300 mb-3"></i>
                    <h4 class="text-lg font-bold text-gray-500">Belum Ada Informasi Baru</h4>
                    <p class="text-gray-400 text-sm">Kembali lagi nanti untuk mendapat pembaruan seputar Gunung Lawu.</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ========================== ABOUT SECTION ========================== -->
    <section id="about" class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-6">
            <div class="flex flex-col lg:flex-row items-center gap-16">

                <!-- Kiri: Gambar dengan Aksen -->
                <div class="w-full lg:w-1/2 relative">
                    <div class="relative z-10 rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                        <img src="{{ asset('assets/images/about_image.jpg') }}" alt="Pendaki Lawu"
                            class="w-full h-[500px] object-cover">
                    </div>
                    <!-- Box Dekorasi Belakang -->
                    <div class="absolute -bottom-6 -left-6 w-full h-full bg-nature-200 rounded-3xl z-0"></div>

                    <!-- Floating Widget -->
                    <div
                        class="absolute -right-8 bottom-12 bg-white p-6 rounded-2xl smooth-shadow z-20 flex items-center gap-4">
                        <div
                            class="w-16 h-16 bg-nature-100 rounded-full flex items-center justify-center text-nature-600 text-3xl">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-nature-900">200</p>
                            <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Kuota Pendakian Perhari</p>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Teks -->
                <div class="w-full lg:w-1/2 mt-12 lg:mt-0">
                    <span class="text-earth font-bold tracking-wider uppercase flex items-center gap-2">
                        <i class="fa-solid fa-compass"></i> Tentang Jalur
                    </span>
                    <h3 class="font-serif text-4xl text-nature-900 font-bold mt-4 mb-6 leading-tight">Mengenal Lebih Dekat
                        <br> Cemoro Kandang
                    </h3>
                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                        Jalur Cemoro Kandang memiliki karakteristik medan yang relatif landai namun dengan rute yang
                        memutar, menjadikannya pilihan favorit bagi pendaki yang lebih menyukai perjalanan santai menikmati
                        pemandangan hutan pinus yang asri.
                    </p>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-nature-500 mt-1"></i>
                            <span class="text-gray-700">Terdapat 5 Pos Pendakian yang nyaman untuk beristirahat.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-nature-500 mt-1"></i>
                            <span class="text-gray-700">Pemandangan Kawah Candradimuka dari kejauhan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-check text-nature-500 mt-1"></i>
                            <span class="text-gray-700">Vegetasi hutan yang lebat, melindungimu dari terik matahari.</span>
                        </li>
                    </ul>
                    <a href="#tutorial"
                        class="inline-block px-8 py-3 bg-nature-900 text-white rounded-full font-medium hover:bg-earth hover:text-nature-900 transition-colors shadow-lg">
                        Lihat Cara Daftar <i class="fa-solid fa-arrow-right ml-2"></i>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================== TUTORIAL SECTION (TIMELINE) ========================== -->
    <!-- Pengganti tabel HTML lawas menjadi timeline vertikal yang modern -->
    <section id="tutorial" class="py-24 bg-nature-900 text-white relative overflow-hidden">
        <!-- Dekorasi Latar Belakang -->
        <div class="absolute inset-0 opacity-10"
            style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-nature-300 font-semibold tracking-wider uppercase text-sm">Panduan Lengkap</span>
                <h3 class="font-serif text-3xl md:text-5xl font-bold mt-2 mb-4 text-white">Tutorial Registrasi Online</h3>
                <p class="text-nature-100">Ikuti 5 langkah mudah berikut untuk mendapatkan izin pendakian Gunung Lawu via
                    Cemoro Kandang.</p>
            </div>

            <div class="max-w-3xl mx-auto relative timeline-line">

                <!-- Step 1 -->
                <div class="relative z-10 pl-16 md:pl-20 mb-12 group">
                    <div
                        class="absolute left-0 top-0 w-12 h-12 md:w-14 md:h-14 bg-nature-700 border-4 border-nature-900 rounded-full flex items-center justify-center text-earth text-xl group-hover:scale-110 group-hover:bg-earth group-hover:text-nature-900 transition-all duration-300">
                        <i class="fa-solid fa-globe"></i>
                    </div>
                    <div
                        class="bg-nature-800 p-6 md:p-8 rounded-2xl shadow-lg border border-nature-700/50 group-hover:border-nature-500 transition-colors">
                        <span class="text-earth font-bold text-sm mb-2 block">LANGKAH 1</span>
                        <h4 class="text-xl font-bold mb-3 text-white">Akses Website Resmi</h4>
                        <p class="text-nature-200 text-sm leading-relaxed">Buka portal pendaftaran Taman Nasional Gunung
                            Lawu melalui browser di HP atau laptop Anda. Pastikan koneksi internet stabil untuk kelancaran
                            proses.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 pl-16 md:pl-20 mb-12 group">
                    <div
                        class="absolute left-0 top-0 w-12 h-12 md:w-14 md:h-14 bg-nature-700 border-4 border-nature-900 rounded-full flex items-center justify-center text-earth text-xl group-hover:scale-110 group-hover:bg-earth group-hover:text-nature-900 transition-all duration-300">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div
                        class="bg-nature-800 p-6 md:p-8 rounded-2xl shadow-lg border border-nature-700/50 group-hover:border-nature-500 transition-colors">
                        <span class="text-earth font-bold text-sm mb-2 block">LANGKAH 2</span>
                        <h4 class="text-xl font-bold mb-3 text-white">Registrasi & Login Akun</h4>
                        <p class="text-nature-200 text-sm leading-relaxed">Klik menu <strong>Buat Akun / Daftar</strong>.
                            Masukkan email aktif dan buat password. Setelah berhasil, silakan Login menggunakan akun yang
                            baru saja dibuat.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 pl-16 md:pl-20 mb-12 group">
                    <div
                        class="absolute left-0 top-0 w-12 h-12 md:w-14 md:h-14 bg-nature-700 border-4 border-nature-900 rounded-full flex items-center justify-center text-earth text-xl group-hover:scale-110 group-hover:bg-earth group-hover:text-nature-900 transition-all duration-300">
                        <i class="fa-solid fa-file-signature"></i>
                    </div>
                    <div
                        class="bg-nature-800 p-6 md:p-8 rounded-2xl shadow-lg border border-nature-700/50 group-hover:border-nature-500 transition-colors">
                        <span class="text-earth font-bold text-sm mb-2 block">LANGKAH 3</span>
                        <h4 class="text-xl font-bold mb-3 text-white">Isi Form Data Diri & Kelompok</h4>
                        <p class="text-nature-200 text-sm leading-relaxed">Pilih tanggal pendakian. Isi data diri ketua dan
                            seluruh anggota kelompok (Nama, NIK KTP, Alamat, Kontak Darurat). Siapkan juga foto KTP dan
                            Surat Keterangan Sehat untuk diunggah.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative z-10 pl-16 md:pl-20 mb-12 group">
                    <div
                        class="absolute left-0 top-0 w-12 h-12 md:w-14 md:h-14 bg-nature-700 border-4 border-nature-900 rounded-full flex items-center justify-center text-earth text-xl group-hover:scale-110 group-hover:bg-earth group-hover:text-nature-900 transition-all duration-300">
                        <i class="fa-solid fa-tent"></i>
                    </div>
                    <div
                        class="bg-nature-800 p-6 md:p-8 rounded-2xl shadow-lg border border-nature-700/50 group-hover:border-nature-500 transition-colors">
                        <span class="text-earth font-bold text-sm mb-2 block">LANGKAH 4</span>
                        <h4 class="text-xl font-bold mb-3 text-white">Cetak Bukti & Verifikasi di Basecamp</h4>
                        <p class="text-nature-200 text-sm leading-relaxed">Simpan atau cetak E-Tiket/Bukti pendaftaran. Pada
                            hari H, datanglah ke Basecamp Cemoro Kandang. Tunjukkan bukti online kepada petugas tiket,
                            lakukan pembayaran tunai, dan terima Simaksi (Izin Pendakian).</p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="relative z-10 pl-16 md:pl-20 group">
                    <div
                        class="absolute left-0 top-0 w-12 h-12 md:w-14 md:h-14 bg-earth border-4 border-nature-900 rounded-full flex items-center justify-center text-nature-900 text-xl group-hover:scale-110 shadow-[0_0_15px_rgba(234,179,8,0.5)] transition-all duration-300">
                        <i class="fa-solid fa-person-hiking"></i>
                    </div>
                    <div
                        class="bg-gradient-to-br from-nature-700 to-nature-800 p-6 md:p-8 rounded-2xl shadow-lg border border-earth/50">
                        <span class="text-earth font-bold text-sm mb-2 block">LANGKAH 5</span>
                        <h4 class="text-xl font-bold mb-3 text-white">Mulai Pendakian!</h4>
                        <p class="text-nature-100 text-sm leading-relaxed">Pastikan semua perlengkapan, logistik, dan P3K
                            lengkap. Ikuti arahan keselamatan dari ranger, periksa kembali perlengkapan bawaan, dan selamat
                            menikmati keindahan Gunung Lawu dengan bijak (bawa turun sampahmu!).</p>
                    </div>
                </div>

            </div>

            <!-- Call to action di bawah tutorial -->
            <div class="text-center mt-16">
                @guest
                    <a href="/register"
                        class="inline-block px-10 py-4 bg-earth text-nature-900 rounded-full font-bold hover:bg-yellow-400 transition-all shadow-lg transform hover:-translate-y-1">
                        Daftar Sekarang <i class="fa-solid fa-rocket ml-2"></i>
                    </a>
                @endguest
            </div>
        </div>
    </section>
@endsection