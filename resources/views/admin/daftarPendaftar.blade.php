@extends('component.layoutAdmin')

@section('title', 'Data Pendaftaran')

@section('content')
    <div class="lawu-page-header">
        <div>
            <h1 class="lawu-page-title">Daftar Pendaftar Pendakian</h1>
            <p class="lawu-page-subtitle">Kelola, filter, dan validasi check-in maupun check-out rombongan pendaki.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="lawu-alert lawu-alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="lawu-alert lawu-alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div class="flex-grow-1">{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    <!-- 3 Stat Cards (Clean White Surface + Soft Tinted Icons) -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="lawu-kpi-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="lawu-kpi-label">Menunggu Pembayaran</div>
                        <div class="lawu-kpi-value">
                            {{ $stats['pending_payment'] }}<span class="lawu-kpi-unit">Booking</span>
                        </div>
                    </div>
                    <div class="lawu-icon-badge lawu-icon-amber" aria-hidden="true">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lawu-kpi-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="lawu-kpi-label">Sedang Mendaki</div>
                        <div class="lawu-kpi-value">
                            {{ $stats['sedang_mendaki'] }}<span class="lawu-kpi-unit">Grup</span>
                        </div>
                    </div>
                    <div class="lawu-icon-badge lawu-icon-trail" aria-hidden="true">
                        <i class="bi bi-compass-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lawu-kpi-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="lawu-kpi-label">Pendaki Belum Turun</div>
                        <div class="lawu-kpi-value">
                            {{ $stats['pendaki_belum_turun'] }}<span class="lawu-kpi-unit">Orang</span>
                        </div>
                    </div>
                    <div class="lawu-icon-badge lawu-icon-rose" aria-hidden="true">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Unified Control Toolbar (Search + Filters + View Toggle) -->
    <div class="lawu-toolbar">
        <div class="lawu-input-group flex-grow-1" style="min-width: 220px;">
            <span class="lawu-input-addon" aria-hidden="true"><i class="bi bi-search"></i></span>
            <label for="search-bar" class="visually-hidden">Cari nomor TRX atau nama rombongan</label>
            <input type="text" id="search-bar" placeholder="Cari nomor TRX, nama rombongan..." onkeyup="searchFunction()">
        </div>

        <form action="{{ route('admin.pendaftar') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1 flex-lg-grow-0">
            <label for="filter-status" class="visually-hidden">Filter Status</label>
            <select id="filter-status" name="status" class="lawu-select" style="width: auto; min-width: 175px;">
                <option value="">Semua Status</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="Sudah Dibayar" {{ request('status') == 'Sudah Dibayar' ? 'selected' : '' }}>Sudah Dibayar</option>
                <option value="Sedang Mendaki" {{ request('status') == 'Sedang Mendaki' ? 'selected' : '' }}>Sedang Mendaki</option>
                <option value="Hangus" {{ request('status') == 'Hangus' ? 'selected' : '' }}>Hangus</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>

            <label for="filter-tanggal" class="visually-hidden">Filter Tanggal</label>
            <input type="date" id="filter-tanggal" name="tanggal" class="lawu-input lawu-mono" style="width: auto;" value="{{ request('tanggal') }}">

            <button type="submit" class="lawu-btn lawu-btn-primary">
                <i class="bi bi-funnel" aria-hidden="true"></i>
                <span>Filter</span>
            </button>

            @if(request('status') || request('tanggal'))
                <a href="{{ route('admin.pendaftar') }}" class="lawu-btn lawu-btn-ghost lawu-btn-sm" title="Reset filter">
                    Reset
                </a>
            @endif
        </form>

        <div class="lawu-segmented ms-lg-auto" role="group" aria-label="Pilih tampilan daftar">
            <button type="button" class="lawu-segmented-btn active" id="btn-view-card" onclick="toggleView('card')" aria-label="Tampilan Kartu" aria-pressed="true">
                <i class="bi bi-grid" aria-hidden="true"></i>
                <span class="d-none d-sm-inline">Kartu</span>
            </button>
            <button type="button" class="lawu-segmented-btn" id="btn-view-list" onclick="toggleView('list')" aria-label="Tampilan Tabel" aria-pressed="false">
                <i class="bi bi-list-ul" aria-hidden="true"></i>
                <span class="d-none d-sm-inline">Tabel</span>
            </button>
        </div>
    </div>

    <!-- CARD VIEW -->
    <div class="row g-4" id="view-card">
        @forelse($bookings as $booking)
            @php
                $namaArray = explode(', ', $booking->nama_pendaki);
                $tglNaik = \Carbon\Carbon::parse($booking->tanggal);
                $tglTurun = \Carbon\Carbon::parse($booking->tanggal)->addDays($booking->waktu_pendakian - 1);
            @endphp
            <div class="col-md-6 col-xl-4 booking-card booking-item">
                <div class="lawu-card h-100 d-flex flex-column">
                    <div class="lawu-card-header py-3">
                        <span class="lawu-code-badge">
                            <i class="bi bi-ticket-detailed" style="color: var(--lawu-accent);" aria-hidden="true"></i>
                            {{ 'PD' . str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                        </span>

                        <div>
                            @if($booking->status == 'Sudah Dibayar')
                                <span class="lawu-badge lawu-badge-info"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Sudah Dibayar</span>
                            @elseif($booking->status == 'Pending')
                                <span class="lawu-badge lawu-badge-amber"><i class="bi bi-clock-history" aria-hidden="true"></i> Menunggu Bayar</span>
                            @elseif($booking->status == 'Sedang Mendaki')
                                <span class="lawu-badge lawu-badge-trail"><i class="bi bi-compass-fill" aria-hidden="true"></i> Sedang Mendaki</span>
                            @elseif($booking->status == 'Selesai')
                                <span class="lawu-badge lawu-badge-success"><i class="bi bi-check-all" aria-hidden="true"></i> Selesai</span>
                            @elseif($booking->status == 'Hangus')
                                <span class="lawu-badge lawu-badge-stone"><i class="bi bi-slash-circle" aria-hidden="true"></i> Hangus</span>
                            @else
                                <span class="lawu-badge lawu-badge-rose"><i class="bi bi-x-circle-fill" aria-hidden="true"></i> Dibatalkan</span>
                            @endif
                        </div>
                    </div>

                    <div class="lawu-card-body d-flex flex-column flex-grow-1 gap-3">
                        <div>
                            <h2 class="lawu-card-title text-truncate" style="font-size: 1.05rem;">
                                Rombongan {{ $namaArray[0] ?? 'Tidak Diketahui' }}
                            </h2>
                            <div class="lawu-mono mt-1" style="font-size: 0.78rem; color: var(--lawu-text-muted);">
                                {{ $booking->user->no_HP ?? $booking->telp_ketua }}
                            </div>
                        </div>

                        <div class="p-3 rounded-3 d-flex flex-column gap-2" style="background-color: var(--lawu-surface-subtle); border: 1px solid var(--lawu-border); font-size: 0.825rem;">
                            <div class="d-flex justify-content-between gap-2">
                                <span style="color: var(--lawu-text-muted);">Tanggal Naik</span>
                                <span class="lawu-mono fw-semibold">{{ $tglNaik->format('d M Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between gap-2">
                                <span style="color: var(--lawu-text-muted);">Tanggal Turun</span>
                                <span class="lawu-mono fw-semibold">{{ $tglTurun->format('d M Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between gap-2">
                                <span style="color: var(--lawu-text-muted);">Jumlah Peserta</span>
                                <span class="lawu-mono fw-semibold">{{ $booking->jumlah_orang }} Orang</span>
                            </div>
                            <div class="d-flex justify-content-between gap-2 pt-2 border-top" style="border-color: var(--lawu-border) !important;">
                                <span style="color: var(--lawu-text-muted);">Total Tagihan</span>
                                <span class="lawu-mono fw-semibold" style="color: var(--lawu-accent);">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Lampiran KTP -->
                        <div>
                            <div class="fw-semibold mb-2" style="font-size: 0.78rem; color: var(--lawu-text-muted);">Lampiran KTP Ketua</div>
                            @if($booking->user && $booking->user->lampiran_ktp)
                                <a href="{{ asset('storage/' . $booking->user->lampiran_ktp) }}" target="_blank" class="d-block rounded-3 overflow-hidden border" style="border-color: var(--lawu-border) !important;">
                                    <img src="{{ asset('storage/' . $booking->user->lampiran_ktp) }}" alt="Lampiran KTP {{ $namaArray[0] ?? 'Ketua' }}" class="w-100" style="height: 120px; object-fit: cover;">
                                </a>
                            @else
                                <div class="py-2 px-3 rounded-3 text-center" style="background-color: var(--lawu-surface-subtle); border: 1px dashed var(--lawu-border-strong); font-size: 0.78rem; color: var(--lawu-text-muted);">
                                    Tidak ada lampiran KTP
                                </div>
                            @endif
                        </div>

                        <!-- Daftar Anggota -->
                        <div>
                            <div class="fw-semibold mb-1" style="font-size: 0.78rem; color: var(--lawu-text-muted);">Anggota ({{ count($namaArray) }})</div>
                            <ul class="list-unstyled mb-0 overflow-auto pe-1" style="max-height: 92px; font-size: 0.8125rem;">
                                @foreach($namaArray as $index => $nama)
                                    <li class="py-1 border-bottom" style="border-color: var(--lawu-border) !important;">
                                        <span class="lawu-mono me-1" style="color: var(--lawu-text-muted);">{{ $index + 1 }}.</span>
                                        <span class="fw-medium">{{ $nama }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Status Notes -->
                        @if($booking->status == 'Pending')
                            <div class="p-2 px-3 rounded-3" style="background-color: var(--lawu-amber-bg); border: 1px solid var(--lawu-amber-border); color: var(--lawu-amber-text); font-size: 0.76rem;">
                                Belum dibayar. Jika melewati 3 jam, status otomatis menjadi <strong>Hangus</strong>.
                            </div>
                        @elseif($booking->status == 'Hangus')
                            <div class="p-2 px-3 rounded-3" style="background-color: var(--lawu-stone-bg); border: 1px solid var(--lawu-stone-border); color: var(--lawu-stone-text); font-size: 0.76rem;">
                                @if(in_array($booking->payment_status, ['settlement', 'capture']))
                                    Hangus karena pendaki tidak datang ke basecamp untuk validasi check-in.
                                @else
                                    Hangus karena melewati batas waktu pembayaran 3 jam.
                                @endif
                            </div>
                        @elseif($booking->status == 'Selesai')
                            <div class="p-2 px-3 rounded-3" style="background-color: var(--lawu-success-bg); border: 1px solid var(--lawu-success-border); color: var(--lawu-success-text); font-size: 0.76rem;">
                                Pendakian selesai dan rombongan sudah divalidasi Check-Out.
                            </div>
                        @elseif($booking->status == 'Dibatalkan')
                            <div class="p-2 px-3 rounded-3" style="background-color: var(--lawu-rose-bg); border: 1px solid var(--lawu-rose-border); color: var(--lawu-rose-text); font-size: 0.76rem;">
                                Dibatalkan oleh pendaki sebelum melakukan pembayaran.
                            </div>
                        @endif
                    </div>

                    <!-- Card Footer Actions -->
                    <div class="p-3 pt-0 d-flex flex-column gap-2">
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.pendaftar.show', $booking->id) }}" class="lawu-btn lawu-btn-secondary lawu-btn-sm flex-grow-1">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                                <span>Detail</span>
                            </a>

                            @if($booking->status == 'Sudah Dibayar')
                                @php
                                    $isBisaCheckIn = now()->startOfDay()->gte($tglNaik->copy()->startOfDay());
                                @endphp
                                @if($isBisaCheckIn)
                                    <button type="button"
                                        onclick="if(confirm('Proses Check-In?')) { document.getElementById('form-checkin-{{ $booking->id }}').submit(); }"
                                        class="lawu-btn lawu-btn-primary lawu-btn-sm flex-grow-1">
                                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                                        <span>Check-In</span>
                                    </button>
                                @else
                                    <button type="button" class="lawu-btn lawu-btn-secondary lawu-btn-sm flex-grow-1" title="Belum bisa check-in sebelum tanggal naik" disabled>
                                        <i class="bi bi-lock" aria-hidden="true"></i>
                                        <span>Tertunda</span>
                                    </button>
                                @endif
                                <form id="form-checkin-{{ $booking->id }}" action="{{ route('admin.checkin', $booking->id) }}" method="POST" class="d-none">@csrf</form>

                            @elseif($booking->status == 'Sedang Mendaki')
                                @php
                                    $isSurvivor = now() > $tglTurun->copy()->endOfDay();
                                @endphp
                                @if($isSurvivor)
                                    <button type="button"
                                        onclick="if(confirm('Proses Check-Out (Survivor)?')) { document.getElementById('form-checkout-{{ $booking->id }}').submit(); }"
                                        class="lawu-btn lawu-btn-danger lawu-btn-sm flex-grow-1">
                                        <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                                        <span>Survivor</span>
                                    </button>
                                @else
                                    <button type="button"
                                        onclick="if(confirm('Proses Check-Out?')) { document.getElementById('form-checkout-{{ $booking->id }}').submit(); }"
                                        class="lawu-btn lawu-btn-amber lawu-btn-sm flex-grow-1">
                                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                        <span>Check-Out</span>
                                    </button>
                                @endif
                                <form id="form-checkout-{{ $booking->id }}" action="{{ route('admin.checkout', $booking->id) }}" method="POST" class="d-none">@csrf</form>
                            @endif
                        </div>

                        @if($booking->status == 'Sudah Dibayar' && !now()->startOfDay()->gte($tglNaik->copy()->startOfDay()))
                            <div class="text-center lawu-mono" style="font-size: 0.72rem; color: var(--lawu-rose-text);">
                                Jadwal Check-In mulai {{ $tglNaik->format('d M Y') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="lawu-card text-center py-5 px-4">
                    <i class="bi bi-clipboard2-x fs-1 d-block mb-2" style="color: var(--lawu-border-strong);" aria-hidden="true"></i>
                    <div class="fw-semibold mb-1">Tidak ada data pendaftaran</div>
                    <p class="small mb-0" style="color: var(--lawu-text-muted);">Coba ubah filter status atau tanggal untuk melihat pendaftaran lainnya.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- LIST VIEW -->
    <div class="lawu-card overflow-hidden d-none" id="view-list">
        <div class="table-responsive">
            <table class="lawu-table">
                <thead>
                    <tr>
                        <th>TRX ID</th>
                        <th>Rombongan</th>
                        <th>Jadwal Pendakian</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        @php
                            $namaArray = explode(', ', $booking->nama_pendaki);
                            $tglNaik = \Carbon\Carbon::parse($booking->tanggal);
                            $tglTurun = \Carbon\Carbon::parse($booking->tanggal)->addDays($booking->waktu_pendakian - 1);
                        @endphp
                        <tr class="booking-item">
                            <td class="text-nowrap">
                                <span class="lawu-code-badge">
                                    {{ 'PD' . str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold" style="color: var(--lawu-text);">{{ $namaArray[0] ?? 'Tidak Diketahui' }}</div>
                                <div class="lawu-mono" style="font-size: 0.78rem; color: var(--lawu-text-muted);">
                                    {{ $booking->jumlah_orang }} Orang
                                </div>
                            </td>
                            <td class="text-nowrap lawu-mono" style="font-size: 0.8125rem;">
                                <div><span style="color: var(--lawu-text-muted); font-family: var(--lawu-font-body);">Naik:</span> {{ $tglNaik->format('d/m/Y') }}</div>
                                <div style="color: var(--lawu-text-secondary);"><span style="color: var(--lawu-text-muted); font-family: var(--lawu-font-body);">Turun:</span> {{ $tglTurun->format('d/m/Y') }}</div>
                            </td>
                            <td class="text-nowrap">
                                @if($booking->status == 'Sudah Dibayar')
                                    <span class="lawu-badge lawu-badge-info"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Sudah Dibayar</span>
                                @elseif($booking->status == 'Pending')
                                    <span class="lawu-badge lawu-badge-amber"><i class="bi bi-clock-history" aria-hidden="true"></i> Menunggu Bayar</span>
                                @elseif($booking->status == 'Sedang Mendaki')
                                    <span class="lawu-badge lawu-badge-trail"><i class="bi bi-compass-fill" aria-hidden="true"></i> Sedang Mendaki</span>
                                @elseif($booking->status == 'Selesai')
                                    <span class="lawu-badge lawu-badge-success"><i class="bi bi-check-all" aria-hidden="true"></i> Selesai</span>
                                @elseif($booking->status == 'Hangus')
                                    <span class="lawu-badge lawu-badge-stone"><i class="bi bi-slash-circle" aria-hidden="true"></i> Hangus</span>
                                @else
                                    <span class="lawu-badge lawu-badge-rose"><i class="bi bi-x-circle-fill" aria-hidden="true"></i> Dibatalkan</span>
                                @endif
                            </td>
                            <td class="lawu-mono fw-semibold text-nowrap">
                                Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('admin.pendaftar.show', $booking->id) }}" class="lawu-btn lawu-btn-secondary lawu-btn-sm">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                        <span>Detail</span>
                                    </a>

                                    @if($booking->status == 'Sudah Dibayar')
                                        @php
                                            $isBisaCheckIn = now()->startOfDay()->gte($tglNaik->copy()->startOfDay());
                                        @endphp
                                        @if($isBisaCheckIn)
                                            <button type="button"
                                                onclick="if(confirm('Proses Check-In?')) { document.getElementById('form-checkin-list-{{ $booking->id }}').submit(); }"
                                                class="lawu-btn lawu-btn-primary lawu-btn-sm">
                                                Check-In
                                            </button>
                                        @else
                                            <button type="button" class="lawu-btn lawu-btn-secondary lawu-btn-sm" title="Berlaku {{ $tglNaik->format('d M Y') }}" disabled>
                                                <i class="bi bi-lock" aria-hidden="true"></i>
                                                <span>{{ $tglNaik->format('d M') }}</span>
                                            </button>
                                        @endif
                                        <form id="form-checkin-list-{{ $booking->id }}" action="{{ route('admin.checkin', $booking->id) }}" method="POST" class="d-none">@csrf</form>

                                    @elseif($booking->status == 'Sedang Mendaki')
                                        @php
                                            $isSurvivor = now() > $tglTurun->copy()->endOfDay();
                                        @endphp
                                        @if($isSurvivor)
                                            <button type="button"
                                                onclick="if(confirm('Proses Check-Out (Survivor)?')) { document.getElementById('form-checkout-list-{{ $booking->id }}').submit(); }"
                                                class="lawu-btn lawu-btn-danger lawu-btn-sm">
                                                <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                                                <span>Survivor</span>
                                            </button>
                                        @else
                                            <button type="button"
                                                onclick="if(confirm('Proses Check-Out?')) { document.getElementById('form-checkout-list-{{ $booking->id }}').submit(); }"
                                                class="lawu-btn lawu-btn-amber lawu-btn-sm">
                                                Check-Out
                                            </button>
                                        @endif
                                        <form id="form-checkout-list-{{ $booking->id }}" action="{{ route('admin.checkout', $booking->id) }}" method="POST" class="d-none">@csrf</form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5" style="color: var(--lawu-text-muted);">
                                Tidak ada data pendaftaran yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">{{ $bookings->links() }}</div>

    <script>
        function searchFunction() {
            const input = document.getElementById("search-bar");
            const filter = input.value.toUpperCase();
            const items = document.getElementsByClassName("booking-item");
            for (let i = 0; i < items.length; i++) {
                const textContent = items[i].textContent || items[i].innerText;
                items[i].style.display = textContent.toUpperCase().indexOf(filter) > -1 ? "" : "none";
            }
        }

        let currentView = localStorage.getItem('adminBookingView') || 'card';

        function toggleView(view) {
            currentView = view;
            localStorage.setItem('adminBookingView', view);
            updateView();
        }

        function updateView() {
            const btnCard = document.getElementById('btn-view-card');
            const btnList = document.getElementById('btn-view-list');
            const viewCard = document.getElementById('view-card');
            const viewList = document.getElementById('view-list');

            const isCard = currentView === 'card';
            viewCard.classList.toggle('d-none', !isCard);
            viewList.classList.toggle('d-none', isCard);
            btnCard.classList.toggle('active', isCard);
            btnList.classList.toggle('active', !isCard);
            btnCard.setAttribute('aria-pressed', String(isCard));
            btnList.setAttribute('aria-pressed', String(!isCard));
        }

        document.addEventListener('DOMContentLoaded', updateView);
    </script>
@endsection
