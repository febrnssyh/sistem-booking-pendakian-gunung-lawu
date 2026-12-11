@extends('component.layout')

@section('content')
    <div class="pt-32 pb-16 bg-nature-50 min-h-screen flex items-start justify-center">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="mb-8 text-center animate__animated animate__fadeInDown">
                <h2 class="font-serif text-3xl md:text-4xl text-nature-900 font-bold mb-2">Detail Pendaftaran</h2>
                <p class="text-gray-600">Terima kasih telah melakukan pendaftaran pendakian Gunung Lawu.</p>
                <div class="h-1 w-16 bg-earth mx-auto mt-4 rounded-full"></div>
            </div>

            <div
                class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden relative smooth-shadow animate__animated animate__fadeInUp print-ticket">

                <!-- Card Header -->
                <div
                    class="bg-nature-900 px-6 py-5 flex flex-col md:flex-row justify-between items-center border-b-4 border-earth gap-2">
                    <span class="font-bold text-white tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-ticket text-earth"></i>
                        ID Pendaftaran: PD{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                    </span>
                    <span
                        class="text-nature-200 text-sm bg-nature-800 px-3 py-1 rounded-full border border-nature-700 font-mono">
                        <i class="fa-solid fa-hashtag mr-1"></i>{{ $booking->order_id }}
                    </span>
                </div>

                <!-- Card Body -->
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                        <!-- Informasi Ketua Kelompok -->
                        <div>
                            <h5
                                class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-5 flex items-center">
                                <div
                                    class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                                    <i class="fa-solid fa-user-tie text-sm"></i>
                                </div>
                                Ketua Kelompok
                            </h5>
                            <div class="space-y-4 text-sm">
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">Nama Lengkap</span>
                                    <span class="font-bold text-nature-900 text-right">{{ $booking->nama_ketua }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">NIK KTP</span>
                                    <span class="font-medium text-gray-800 font-mono">{{ $booking->nik_ketua }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">No. Telepon</span>
                                    <span class="font-medium text-gray-800">{{ $booking->telp_ketua }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">Telp. Darurat</span>
                                    <span class="font-medium text-red-600">{{ $booking->telp_darurat }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Pendakian -->
                        <div>
                            <h5
                                class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-5 flex items-center">
                                <div
                                    class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                                    <i class="fa-solid fa-mountain text-sm"></i>
                                </div>
                                Detail Pendakian
                            </h5>
                            <div class="space-y-4 text-sm">
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">Tanggal Naik</span>
                                    <span
                                        class="font-bold text-nature-900">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d F Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">Lama Pendakian</span>
                                    <span class="font-medium text-gray-800">{{ $booking->waktu_pendakian }} Hari</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">Jumlah Peserta</span>
                                    <span
                                        class="font-bold text-nature-900 bg-nature-100 text-nature-800 px-2 py-0.5 rounded">{{ $booking->jumlah_orang }}
                                        Orang</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-2">
                                    <span class="text-gray-500">Total Tagihan</span>
                                    <span class="font-bold text-lg text-earth">Rp
                                        {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pt-1">
                                    <span class="text-gray-500">Status Bayar</span>
                                    <div>
                                        @if($booking->status == 'Sudah Dibayar' || $booking->status == 'settlement' || $booking->payment_status == 'settlement' || $booking->payment_status == 'capture')
                                            <span
                                                class="bg-green-100 text-green-800 text-xs px-3 py-1.5 rounded-full font-bold shadow-sm border border-green-200"><i
                                                    class="fa-solid fa-check mr-1"></i> SUDAH DIBAYAR</span>
                                        @elseif($booking->status == 'Dibatalkan' || $booking->status == 'expire' || $booking->payment_status == 'expire' || $booking->payment_status == 'cancel')
                                            <span
                                                class="bg-red-100 text-red-800 text-xs px-3 py-1.5 rounded-full font-bold shadow-sm border border-red-200"><i
                                                    class="fa-solid fa-xmark mr-1"></i> DIBATALKAN</span>
                                        @elseif($booking->status == 'Hangus')
                                            <span
                                                class="bg-gray-800 text-white text-xs px-3 py-1.5 rounded-full font-bold shadow-sm border border-gray-900"><i
                                                    class="fa-solid fa-clock-rotate-left mr-1"></i> HANGUS</span>
                                        @else
                                            <span
                                                class="bg-yellow-100 text-yellow-800 text-xs px-3 py-1.5 rounded-full font-bold shadow-sm border border-yellow-200"><i
                                                    class="fa-regular fa-clock mr-1"></i>
                                                {{ strtoupper($booking->status) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Anggota -->
                    <div class="mt-8">
                        <h5 class="font-bold text-lg text-nature-800 border-b border-gray-200 pb-3 mb-4 flex items-center">
                            <div
                                class="w-8 h-8 rounded-full bg-nature-100 text-nature-600 flex items-center justify-center mr-3">
                                <i class="fa-solid fa-users text-sm"></i>
                            </div>
                            Daftar Anggota Rombongan
                        </h5>
                        <div class="bg-gray-50 rounded-xl border border-gray-200 p-5 shadow-inner">
                            @php
                                // Pisahkan nama_pendaki berdasarkan koma atau baris baru jika disimpan sebagai string gabungan
                                $namaAnggota = explode(',', $booking->nama_pendaki);
                                if (count($namaAnggota) <= 1) {
                                    // Coba pisah dengan newline jika formatnya berbeda
                                    $namaAnggota = explode("\n", $booking->nama_pendaki);
                                }
                            @endphp

                            <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($namaAnggota as $index => $nama)
                                    @if(trim($nama) !== '')
                                        <li
                                            class="flex items-center gap-2 text-sm text-gray-700 bg-white p-2.5 rounded-lg border border-gray-100 shadow-sm">
                                            <span
                                                class="w-6 h-6 rounded-full bg-nature-100 text-nature-700 flex items-center justify-center text-xs font-bold">{{ $index + 1 }}</span>
                                            <span class="font-medium truncate" title="{{ trim($nama) }}">{{ trim($nama) }}</span>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-10 flex flex-col sm:flex-row justify-center items-center gap-4 no-print">
                        <a href="{{ route('riwayatPendaftaran') }}"
                            class="w-full sm:w-auto px-8 py-3 bg-gray-100 text-gray-700 rounded-full font-bold hover:bg-gray-200 transition-colors shadow-sm text-center">
                            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Riwayat
                        </a>

                        <!-- Jika lunas, tampilkan tombol cetak / download tiket -->
                        @if($booking->status == 'Sudah Dibayar' || $booking->status == 'settlement' || $booking->payment_status == 'settlement' || $booking->payment_status == 'capture')
                            <div class="flex flex-col items-center gap-2">
                                <button onclick="window.print()"
                                    class="w-full sm:w-auto px-8 py-3 bg-nature-700 text-white rounded-full font-bold hover:bg-earth hover:text-nature-900 transition-all shadow-md transform hover:-translate-y-1 text-center flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-print"></i> Cetak Bukti / Simpan PDF
                                </button>
                                <span class="text-xs text-gray-400 italic font-medium"><i
                                        class="fa-solid fa-circle-info mr-1"></i>Pilih "Save as PDF" / "Simpan sebagai PDF" pada
                                    jendela cetak.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 1.5cm;
            }

            body {
                background-color: white !important;
            }

            /* Menyembunyikan elemen web yang tidak perlu */
            nav,
            #navbar,
            footer,
            #backToTop,
            .no-print,
            .animate__fadeInDown {
                display: none !important;
            }

            .pt-24 {
                padding-top: 0 !important;
            }

            .pb-16 {
                padding-bottom: 0 !important;
            }

            .container {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .min-h-screen {
                min-height: auto !important;
            }

            /* Styling Khusus Card menjadi bentuk Tiket */
            .print-ticket {
                box-shadow: none !important;
                border: 2px dashed #233625 !important;
                border-radius: 16px !important;
                page-break-inside: avoid;
                margin-top: 10px;
            }

            /* Watermark Logo in Print */
            .print-ticket::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 350px;
                height: 350px;
                background-image: url("{{ asset('assets/images/logo2.png') }}");
                background-position: center;
                background-size: contain;
                background-repeat: no-repeat;
                opacity: 0.08;
                z-index: 0;
                pointer-events: none;
                filter: grayscale(100%);
            }

            .print-ticket>* {
                position: relative;
                z-index: 1;
            }

            /* Memaksa warna tercetak akurat */
            .bg-nature-900 {
                background-color: #233625 !important;
                color: white !important;
            }

            .bg-nature-100 {
                background-color: #e3ebe3 !important;
            }

            .bg-gray-50 {
                background-color: #f9fafb !important;
            }

            .text-earth {
                color: #eab308 !important;
            }

            .border-earth {
                border-color: #eab308 !important;
            }

            .text-white {
                color: white !important;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
@endsection