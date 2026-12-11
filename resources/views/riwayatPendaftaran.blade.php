@extends('component.layout')

@section('content')
    <div class="pt-32 pb-16 bg-nature-50 min-h-screen">
        <div class="container mx-auto px-6 max-w-6xl">

            @if(session('success'))
                <div
                    class="bg-green-100 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 flex items-center justify-between text-sm shadow-sm animate__animated animate__fadeInDown">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-green-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="text-green-600 hover:text-green-800"><i
                            class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div
                    class="bg-red-100 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 flex items-center justify-between text-sm shadow-sm animate__animated animate__fadeInDown">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="text-red-600 hover:text-red-800"><i
                            class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            <div
                class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4 animate__animated animate__fadeIn">
                <div>
                    <h2 class="font-serif text-3xl font-bold text-nature-900">Riwayat Pendaftaran dan Pembayaran</h2>
                    <p class="text-gray-600 mt-1">Kelola dan pantau status pendaftaran pendakian Anda.</p>
                </div>
                <a href="{{ route('bookings.create') }}"
                    class="bg-nature-700 text-white px-6 py-2.5 rounded-full hover:bg-earth hover:text-nature-900 transition-colors shadow-md text-sm font-semibold flex items-center justify-center gap-2 w-full md:w-auto">
                    <i class="fa-solid fa-plus"></i> Buat Pendaftaran Baru
                </a>
            </div>

            @if($bookings->isEmpty())
                <div
                    class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center animate__animated animate__fadeInUp">
                    <div class="w-24 h-24 bg-nature-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-folder-open text-4xl text-nature-300"></i>
                    </div>
                    <h3 class="text-xl font-bold text-nature-900 mb-2">Belum Ada Riwayat Pendaftaran</h3>
                    <p class="text-gray-500 mb-6">Anda belum pernah melakukan pendaftaran pendakian Gunung Lawu.</p>
                    <a href="{{ route('bookings.create') }}"
                        class="inline-block bg-earth text-nature-900 font-bold px-8 py-3 rounded-full hover:bg-yellow-400 transition-all shadow-md transform hover:-translate-y-1">
                        Daftar Pendakian Sekarang
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($bookings as $riwayat)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition-all duration-300 transform hover:-translate-y-1 animate__animated animate__fadeInUp"
                            @style(['animation-delay: ' . ($loop->index * 100) . 'ms'])
                            <!-- Card Header -->
                            <div class="bg-nature-50 p-4 border-b border-gray-200 flex justify-between items-center">
                                <span class="text-xs font-bold text-nature-600 tracking-wider">
                                    <i class="fa-solid fa-ticket mr-1"></i> ID: PD{{ str_pad($riwayat->id, 3, '0', STR_PAD_LEFT) }}
                                </span>
                                <a href="{{ route('booking.show', $riwayat->id) }}"
                                    class="text-nature-700 hover:text-earth transition-colors" title="Lihat Detail">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                </a>
                            </div>

                            <!-- Card Body -->
                            <div class="p-5 flex-grow flex flex-col">
                                <h5 class="font-serif font-bold text-lg text-nature-900 mb-4 line-clamp-1"
                                    title="{!! $riwayat->nama_ketua !!} (Ketua)">{!! $riwayat->nama_ketua !!} & Rombongan</h5>

                                <div class="space-y-3 mb-4 text-sm flex-grow">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500"><i class="fa-regular fa-calendar md-w-4 mr-2"></i>Tanggal</span>
                                        <span
                                            class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d-m-Y') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500"><i class="fa-solid fa-users md-w-4 mr-2"></i>Peserta</span>
                                        <span class="font-semibold text-gray-800">{{ $riwayat->jumlah_orang }} Orang</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-500"><i
                                                class="fa-solid fa-money-bill-wave md-w-4 mr-2"></i>Total</span>
                                        <span class="font-bold text-nature-700">Rp
                                            {{ number_format($riwayat->total_harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                <!-- Status Pembayaran -->
                                <div class="pt-4 border-t border-gray-100 flex justify-between items-center mb-4">
                                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Bayar</span>
                                    @if($riwayat->payment_status === 'settlement' || $riwayat->payment_status === 'capture')
                                        <span
                                            class="bg-green-100 text-green-800 text-xs px-3 py-1 rounded-full font-bold shadow-sm">LUNAS</span>
                                    @elseif($riwayat->payment_status === 'pending')
                                        <span
                                            class="bg-yellow-100 text-yellow-800 text-xs px-3 py-1 rounded-full font-bold shadow-sm">MENUNGGU</span>
                                    @elseif($riwayat->status === 'Hangus')
                                        <span
                                            class="bg-gray-800 text-white text-xs px-3 py-1 rounded-full font-bold shadow-sm border border-gray-900"><i class="fa-solid fa-clock-rotate-left mr-1"></i>HANGUS</span>
                                    @elseif($riwayat->payment_status === 'expire' || $riwayat->payment_status === 'cancel' || $riwayat->status === 'Dibatalkan')
                                        <span
                                            class="bg-red-100 text-red-800 text-xs px-3 py-1 rounded-full font-bold shadow-sm">DIBATALKAN</span>
                                    @else
                                        <span
                                            class="bg-gray-100 text-gray-600 text-xs px-3 py-1 rounded-full font-bold shadow-sm">{{ strtoupper($riwayat->payment_status ?? 'BELUM ADA') }}</span>
                                    @endif
                                </div>

                                <!-- Footer Actions -->
                                <div class="mt-auto space-y-2">
                                    @if($riwayat->status == 'Pending' && $riwayat->payment_status !== 'settlement' && $riwayat->payment_status !== 'expire' && $riwayat->payment_status !== 'cancel' && strtolower($riwayat->payment_status ?? '') !== 'lunas')
                                        <form action="{{ route('booking.bayar', $riwayat->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="w-full bg-nature-700 text-white text-sm font-bold py-2.5 rounded-lg hover:bg-earth hover:text-nature-900 transition-colors shadow-sm flex items-center justify-center gap-2">
                                                <i class="fa-solid fa-credit-card"></i> Pilih Pembayaran
                                            </button>
                                        </form>

                                        <form action="{{ route('booking.batal', $riwayat->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-full bg-white border border-red-200 text-red-600 text-xs font-semibold py-2 rounded-lg hover:bg-red-50 hover:border-red-300 transition-colors">
                                                <i class="fa-solid fa-trash-can mr-1"></i> Batalkan Pendaftaran
                                            </button>
                                        </form>
                                    @else
                                        @if($riwayat->status == 'Sudah Dibayar' || $riwayat->status == 'Sedang Mendaki' || $riwayat->status == 'Selesai')
                                            <a href="{{ route('tiket.show', $riwayat->id) }}" target="_blank"
                                                class="block w-full text-center bg-gray-50 border border-gray-200 text-nature-700 text-sm font-bold py-2.5 rounded-lg hover:bg-earth hover:text-nature-900 hover:border-earth transition-all shadow-sm">
                                                Lihat E-Tiket QR
                                            </a>
                                        @endif
                                        <a href="{{ route('booking.show', $riwayat->id) }}"
                                            class="block w-full text-center {{ ($riwayat->status == 'Sudah Dibayar' || $riwayat->status == 'Sedang Mendaki' || $riwayat->status == 'Selesai') ? 'bg-white border text-gray-700 mt-2' : 'bg-gray-50 border border-gray-200 text-nature-700 text-sm font-bold py-2.5 rounded-lg hover:bg-earth hover:text-nature-900 hover:border-earth transition-all shadow-sm' }} text-sm font-bold py-2.5 rounded-lg hover:bg-gray-100 transition-colors shadow-sm mt-1 mb-2">
                                            Detail Pendaftaran
                                        </a>

                                        @if($riwayat->status == 'Hangus')
                                            <div class="mt-3 p-3 bg-red-50 border border-red-100 rounded-lg">
                                                <p class="text-xs text-red-600 font-medium text-center">
                                                    <i class="fa-solid fa-circle-exclamation mr-1"></i> 
                                                    @if(in_array($riwayat->payment_status, ['settlement', 'capture']))
                                                        hangus karena pendaki tidak datang ke basecamp untuk validasi check-in
                                                    @else
                                                        Pendaftaran ini telah hangus karena melewati batas waktu pembayaran.
                                                    @endif
                                                </p>
                                            </div>
                                        @elseif($riwayat->status == 'Dibatalkan')
                                            <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                                                <p class="text-xs text-gray-600 font-medium text-center">
                                                    <i class="fa-solid fa-ban mr-1"></i> Pendaftaran ini telah dibatalkan pengguna.
                                                </p>
                                            </div>
                                        @elseif($riwayat->status == 'Selesai')
                                            <div class="mt-3 p-3 bg-green-50 border border-green-100 rounded-lg">
                                                <p class="text-xs text-green-600 font-medium text-center">
                                                    <i class="fa-solid fa-check-circle mr-1"></i> Pendakian telah selesai. Terima kasih atas kunjungannya.
                                                </p>
                                            </div>
                                        @elseif($riwayat->status == 'Sudah Dibayar')
                                            <div class="mt-3 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                                                <p class="text-xs text-blue-600 font-medium text-center">
                                                    <i class="fa-solid fa-person-walking-luggage mr-1"></i> Harap datang ke basecamp untuk proses validasi check-in sebelum melakukan pendakian.
                                                </p>
                                            </div>
                                        @elseif($riwayat->status == 'Sedang Mendaki')
                                            <div class="mt-3 p-3 bg-orange-50 border border-orange-100 rounded-lg">
                                                <p class="text-xs text-orange-600 font-medium text-center">
                                                    <i class="fa-solid fa-mountain-sun mr-1"></i> Anda sedang dalam status mendaki. Jaga keselamatan dan patuhi aturan!
                                                </p>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection