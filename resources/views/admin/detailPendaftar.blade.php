@extends('component.layoutAdmin')

@section('title', 'Detail Pendaftar PD' . str_pad($booking->id, 3, '0', STR_PAD_LEFT))

@section('content')
    <div class="lawu-page-header">
        <div>
            <h1 class="lawu-page-title">Detail Pendaftar</h1>
            <p class="lawu-page-subtitle">Informasi lengkap rombongan, kontak darurat, dan status pendakian.</p>
        </div>
        <a href="{{ route('admin.pendaftar') }}" class="lawu-btn lawu-btn-secondary lawu-btn-sm">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="lawu-card overflow-hidden mb-4">
        <div class="lawu-card-header">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="lawu-icon-badge sm lawu-icon-pine" aria-hidden="true">
                    <i class="bi bi-ticket-detailed-fill"></i>
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h2 class="lawu-card-title">ID Pendaftaran: <span class="lawu-mono">PD{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</span></h2>
                        @if($booking->status == 'Sudah Dibayar')
                            <span class="lawu-badge lawu-badge-info">Sudah Dibayar</span>
                        @elseif($booking->status == 'Pending')
                            <span class="lawu-badge lawu-badge-amber">Menunggu Bayar</span>
                        @elseif($booking->status == 'Sedang Mendaki')
                            <span class="lawu-badge lawu-badge-trail">Sedang Mendaki</span>
                        @elseif($booking->status == 'Selesai')
                            <span class="lawu-badge lawu-badge-success">Selesai</span>
                        @elseif($booking->status == 'Hangus')
                            <span class="lawu-badge lawu-badge-stone">Hangus</span>
                        @else
                            <span class="lawu-badge lawu-badge-rose">Dibatalkan</span>
                        @endif
                    </div>
                    <div class="lawu-card-subtitle lawu-mono">Order ID: {{ $booking->order_id }}</div>
                </div>
            </div>
        </div>

        <div class="lawu-card-body p-4">
            <div class="row g-4">
                <!-- Ketua Rombongan -->
                <div class="col-md-6">
                    <h3 class="lawu-card-title pb-2 mb-3 border-bottom d-flex align-items-center gap-2" style="border-color: var(--lawu-border) !important;">
                        <i class="bi bi-person-fill" style="color: var(--lawu-accent);" aria-hidden="true"></i>
                        <span>Ketua Rombongan</span>
                    </h3>
                    <dl class="row mb-0" style="font-size: 0.875rem;">
                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Nama Lengkap</dt>
                        <dd class="col-sm-8 fw-semibold mb-2">{{ $booking->nama_ketua }}</dd>

                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">NIK KTP</dt>
                        <dd class="col-sm-8 lawu-mono fw-semibold mb-2">{{ $booking->nik_ketua }}</dd>

                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">No. Telepon</dt>
                        <dd class="col-sm-8 lawu-mono fw-semibold mb-2">{{ $booking->telp_ketua }}</dd>

                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Telp. Darurat</dt>
                        <dd class="col-sm-8 lawu-mono fw-semibold mb-2" style="color: var(--lawu-rose-text);">{{ $booking->telp_darurat }}</dd>

                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Email</dt>
                        <dd class="col-sm-8 fw-medium mb-2">{{ $booking->email_ketua }}</dd>
                    </dl>

                    @if($booking->user && $booking->user->lampiran_ktp)
                        <div class="mt-3 pt-3 border-top" style="border-color: var(--lawu-border) !important;">
                            <div class="fw-semibold mb-2" style="font-size: 0.8rem; color: var(--lawu-text-muted);">Lampiran KTP</div>
                            <a href="{{ asset('storage/' . $booking->user->lampiran_ktp) }}" target="_blank" class="d-inline-block rounded-3 overflow-hidden border" style="border-color: var(--lawu-border) !important;">
                                <img src="{{ asset('storage/' . $booking->user->lampiran_ktp) }}" style="max-height: 130px; object-fit: cover;" alt="Lampiran KTP {{ $booking->nama_ketua }}">
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Detail Pendakian -->
                <div class="col-md-6">
                    <h3 class="lawu-card-title pb-2 mb-3 border-bottom d-flex align-items-center gap-2" style="border-color: var(--lawu-border) !important;">
                        <i class="bi bi-compass-fill" style="color: var(--lawu-accent);" aria-hidden="true"></i>
                        <span>Detail Pendakian</span>
                    </h3>
                    <dl class="row mb-0" style="font-size: 0.875rem;">
                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Tanggal Naik</dt>
                        <dd class="col-sm-8 lawu-mono fw-semibold mb-2">{{ \Carbon\Carbon::parse($booking->tanggal)->format('d F Y') }}</dd>

                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Tanggal Turun</dt>
                        <dd class="col-sm-8 lawu-mono fw-semibold mb-2">
                            {{ \Carbon\Carbon::parse($booking->tanggal)->addDays($booking->waktu_pendakian - 1)->format('d F Y') }}
                            <span class="fw-normal" style="font-family: var(--lawu-font-body); color: var(--lawu-text-muted);">({{ $booking->waktu_pendakian }} Hari)</span>
                        </dd>

                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Jumlah Peserta</dt>
                        <dd class="col-sm-8 lawu-mono fw-semibold mb-2">{{ $booking->jumlah_orang }} Orang</dd>

                        <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Total Tagihan</dt>
                        <dd class="col-sm-8 lawu-mono fw-semibold mb-2" style="color: var(--lawu-accent);">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</dd>

                        @if($booking->check_in_time)
                            <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Waktu Check-In</dt>
                            <dd class="col-sm-8 lawu-mono fw-semibold mb-2">{{ \Carbon\Carbon::parse($booking->check_in_time)->format('d M Y H:i') }} WIB</dd>
                        @endif

                        @if($booking->check_out_time)
                            <dt class="col-sm-4 fw-medium mb-2" style="color: var(--lawu-text-muted);">Waktu Check-Out</dt>
                            <dd class="col-sm-8 lawu-mono fw-semibold mb-2">{{ \Carbon\Carbon::parse($booking->check_out_time)->format('d M Y H:i') }} WIB</dd>
                        @endif
                    </dl>
                </div>
            </div>

            <!-- Daftar Anggota Rombongan -->
            <div class="mt-5">
                <h3 class="lawu-card-title pb-2 mb-3 border-bottom d-flex align-items-center gap-2" style="border-color: var(--lawu-border) !important;">
                    <i class="bi bi-people-fill" style="color: var(--lawu-accent);" aria-hidden="true"></i>
                    <span>Daftar Anggota Rombongan</span>
                </h3>
                @php
                    $namaArray = explode(',', $booking->nama_pendaki);
                    $nikArray = explode(',', $booking->nik_pendaki);
                    $telpArray = explode(',', $booking->telp_pendaki);
                    $ttlArray = explode(',', $booking->tempat_tanggal_lahir_pendaki);
                    $jkArray = explode(',', $booking->jenis_kelamin_pendaki);
                    $alamatArray = explode(',', $booking->alamat);
                @endphp
                <div class="table-responsive rounded-3 border" style="border-color: var(--lawu-border) !important;">
                    <table class="lawu-table">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 56px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>NIK</th>
                                <th>No. Telp</th>
                                <th>TTL</th>
                                <th>L/P</th>
                                <th>Alamat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($namaArray as $index => $nama)
                                @if(trim($nama) !== '')
                                    <tr>
                                        <td class="text-center lawu-mono" style="color: var(--lawu-text-muted);">{{ $index + 1 }}</td>
                                        <td class="fw-semibold">{{ trim($nama) }}</td>
                                        <td class="lawu-mono">{{ trim($nikArray[$index] ?? '-') }}</td>
                                        <td class="lawu-mono">{{ trim($telpArray[$index] ?? '-') }}</td>
                                        <td>{{ trim($ttlArray[$index] ?? '-') }}</td>
                                        <td>{{ trim($jkArray[$index] ?? '-') }}</td>
                                        <td style="color: var(--lawu-text-secondary);">{{ trim($alamatArray[$index] ?? '-') }}</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer Validation Actions -->
            <div class="mt-4 pt-4 border-top d-flex justify-content-end gap-2" style="border-color: var(--lawu-border) !important;">
                @if($booking->status == 'Sudah Dibayar')
                    @php
                        $tglNaik = \Carbon\Carbon::parse($booking->tanggal)->startOfDay();
                        $isBisaCheckIn = now()->startOfDay()->gte($tglNaik);
                    @endphp
                    @if($isBisaCheckIn)
                        <form id="form-checkin-{{ $booking->id }}" action="{{ route('admin.checkin', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="button"
                                onclick="if(confirm('Proses Check-In rombongan ini?')) { document.getElementById('form-checkin-{{ $booking->id }}').submit(); }"
                                class="lawu-btn lawu-btn-primary px-4">
                                <i class="bi bi-check-circle" aria-hidden="true"></i>
                                <span>Validasi Check-In</span>
                            </button>
                        </form>
                    @else
                        <button type="button" class="lawu-btn lawu-btn-secondary px-4" disabled>
                            <i class="bi bi-lock" aria-hidden="true"></i>
                            <span>Check-In Belum Tersedia</span>
                        </button>
                    @endif
                @elseif($booking->status == 'Sedang Mendaki')
                    <form id="form-checkout-{{ $booking->id }}" action="{{ route('admin.checkout', $booking->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="button"
                            onclick="if(confirm('Proses Check-Out rombongan ini?')) { document.getElementById('form-checkout-{{ $booking->id }}').submit(); }"
                            class="lawu-btn lawu-btn-amber px-4">
                            <i class="bi bi-check-all" aria-hidden="true"></i>
                            <span>Validasi Check-Out</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
