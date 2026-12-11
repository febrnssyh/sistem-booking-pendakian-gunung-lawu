@extends('component.layout')

@section('content')
    <div class="pt-32 pb-16 bg-nature-50 min-h-screen flex items-start justify-center">
        <div class="container mx-auto px-6 max-w-lg">
            <div
                class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden relative smooth-shadow animate__animated animate__zoomIn">

                <!-- Header Resi -->
                <div class="bg-nature-900 px-8 py-6 text-center relative border-b-4 border-earth">
                    <i class="fa-solid fa-mountain-sun text-4xl text-earth mb-3"></i>
                    <h2 class="font-serif text-2xl text-white font-bold tracking-wider">TAMAN NASIONAL<br>GUNUNG LAWU</h2>
                    <p class="text-nature-200 text-sm mt-2">Jl. Pendakian No. 88, Karanganyar</p>

                    <!-- Ornamen Sobekan Kertas Bawah Header -->
                    <div class="absolute -bottom-2 left-0 w-full h-4 bg-white"
                        style="clip-path: polygon(0 0, 5% 100%, 10% 0, 15% 100%, 20% 0, 25% 100%, 30% 0, 35% 100%, 40% 0, 45% 100%, 50% 0, 55% 100%, 60% 0, 65% 100%, 70% 0, 75% 100%, 80% 0, 85% 100%, 90% 0, 95% 100%, 100% 0);">
                    </div>
                </div>

                <!-- Body Resi -->
                <div class="px-8 py-8 pt-10">
                    <div class="text-center mb-6">
                        <span
                            class="inline-block bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded-full font-bold uppercase tracking-widest border border-yellow-200">
                            {{ $booking->status }}
                        </span>
                        <h3 class="text-3xl font-bold text-gray-900 mt-2">Rp
                            {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Total Tagihan Pendakian</p>
                    </div>

                    <div class="space-y-4 text-sm text-gray-700">
                        <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-3">
                            <span class="text-gray-500 text-xs uppercase tracking-wider font-semibold">ID Pendaftaran</span>
                            <span
                                class="font-bold text-gray-900">{{ 'PD' . str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-3">
                            <span class="text-gray-500 text-xs uppercase tracking-wider font-semibold">Nama Ketua</span>
                            <span class="font-bold text-gray-900 text-right max-w-xs">{!! $booking->nama_ketua !!}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-3">
                            <span class="text-gray-500 text-xs uppercase tracking-wider font-semibold">Tanggal</span>
                            <span
                                class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d-m-Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-dashed border-gray-200 pb-3">
                            <span class="text-gray-500 text-xs uppercase tracking-wider font-semibold">Jumlah</span>
                            <span class="font-bold text-gray-900">{{ $booking->jumlah_orang }} Orang</span>
                        </div>
                    </div>

                    <div class="mt-8 space-y-3">
                        @if($booking->status == 'Pending')
                            <button id="pay-button"
                                class="w-full bg-nature-700 text-white font-bold py-3.5 rounded-xl hover:bg-earth hover:text-nature-900 transition-all shadow-md flex items-center justify-center gap-2 text-lg transform hover:-translate-y-0.5">
                                <i class="fa-solid fa-wallet"></i> Bayar Sekarang
                            </button>
                        @endif

                        @if($booking->status == 'Sudah Dibayar' || $booking->status == 'Sedang Mendaki' || $booking->status == 'Selesai')
                            <a href="{{ route('tiket.show', $booking->id) }}" target="_blank"
                                class="w-full bg-nature-700 text-white font-bold py-3.5 rounded-xl hover:bg-earth hover:text-nature-900 transition-all shadow-md flex items-center justify-center gap-2 text-lg transform hover:-translate-y-0.5">
                                <i class="fa-solid fa-qrcode"></i> Lihat E-Tiket QR
                            </a>
                        @endif

                        <a href="{{ url()->previous() }}"
                            class="w-full block text-center bg-gray-100 text-gray-600 font-bold py-3.5 rounded-xl hover:bg-gray-200 transition-colors">
                            Kembali
                        </a>

                        @if($booking->status == 'Pending')
                            <form action="{{ route('booking.batal', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full block text-center bg-white border border-red-500 text-red-500 font-bold py-3.5 rounded-xl hover:bg-red-50 transition-colors flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-xmark"></i> Batalkan Pendaftaran
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.clientKey') }}"></script>
    <script type="text/javascript">
        document.getElementById('pay-button').onclick = function () {
            snap.pay('{{ $snapToken }}');
        };
    </script>
@endsection