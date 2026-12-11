@extends('component.layoutAdmin')

@section('title', 'Dashboard Operasional')

@section('content')
    <!-- Page Header -->
    <div class="lawu-page-header">
        <div>
            <h1 class="lawu-page-title">Dashboard</h1>
            <p class="lawu-page-subtitle">
                Selamat datang kembali, <span class="fw-semibold" style="color: var(--lawu-text);">{{ Auth::guard('admin')->user()->name }}</span>. Pantau status jalur dan validasi pendaki hari ini.
            </p>
        </div>
        <div class="lawu-date-chip lawu-tabular">
            <i class="bi bi-calendar3" aria-hidden="true"></i>
            <span>{{ \Carbon\Carbon::now()->format('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Flash Notifications -->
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

    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="lawu-kpi-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="lawu-kpi-label">Total Pendaftar</div>
                        <div class="lawu-kpi-value">
                            {{ $jumlahMember }}<span class="lawu-kpi-unit">Akun</span>
                        </div>
                    </div>
                    <div class="lawu-icon-badge lawu-icon-pine" aria-hidden="true">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="lawu-kpi-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="lawu-kpi-label">Jadwal Naik Hari Ini</div>
                        <div class="lawu-kpi-value">
                            {{ $totalPendakiHariIni }}<span class="lawu-kpi-unit">Orang</span>
                        </div>
                    </div>
                    <div class="lawu-icon-badge lawu-icon-success" aria-hidden="true">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            <div class="lawu-kpi-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="lawu-kpi-label">On-Mountain (Aktif)</div>
                        <div class="lawu-kpi-value">
                            {{ $pendakiAktif }}<span class="lawu-kpi-unit">Orang</span>
                        </div>
                    </div>
                    <div class="lawu-icon-badge lawu-icon-rose" aria-hidden="true">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6">
            @php
                $usedQuota = max(0, $dailyQuota - $remainingQuota);
                $percentage = $dailyQuota > 0 ? min(100, round(($usedQuota / $dailyQuota) * 100)) : 0;
                $barTone = $percentage >= 85 ? 'rose' : ($percentage >= 55 ? 'amber' : 'pine');
            @endphp
            <div class="lawu-kpi-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="lawu-kpi-label">Sisa Kuota Hari Ini</div>
                        <div class="lawu-kpi-value">
                            {{ $remainingQuota }}<span class="lawu-kpi-unit lawu-mono">/ {{ $dailyQuota }}</span>
                        </div>
                    </div>
                    <div class="lawu-icon-badge lawu-icon-amber" aria-hidden="true">
                        <i class="bi bi-ticket-detailed-fill"></i>
                    </div>
                </div>
                <div class="lawu-progress" role="progressbar" aria-label="Terpakai {{ $percentage }} persen dari kuota harian" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                    <div class="lawu-progress-bar {{ $barTone }}" style="width: {{ $percentage }}%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Operational Tools: E-Ticket Scanner & Quota Settings -->
    <div class="row g-4 mb-4">
        <!-- Scanner QR Code E-Tiket -->
        <div class="col-lg-6">
            <div class="lawu-card h-100 d-flex flex-column">
                <div class="lawu-card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="lawu-icon-badge sm lawu-icon-pine" aria-hidden="true">
                            <i class="bi bi-qr-code-scan"></i>
                        </div>
                        <div>
                            <h2 class="lawu-card-title">Scanner E-Tiket (Webcam)</h2>
                            <p class="lawu-card-subtitle">Validasi check-in dan check-out via kamera atau scanner USB</p>
                        </div>
                    </div>
                </div>

                <div class="lawu-card-body d-flex flex-column justify-content-between flex-grow-1 gap-4">
                    <div>
                        <!-- Viewfinder Init Area -->
                        <div class="lawu-viewfinder" id="scanner-init-area">
                            <div class="lawu-viewfinder-icon" aria-hidden="true">
                                <i class="bi bi-camera-video"></i>
                            </div>
                            <div class="fw-semibold mb-1" style="font-size: 0.9rem; color: var(--lawu-text);">Kamera Webcam Siap Digunakan</div>
                            <p class="mb-3 mx-auto" style="font-size: 0.8125rem; color: var(--lawu-text-muted); max-width: 340px;">
                                Kamera dinonaktifkan secara default untuk menghemat daya. Aktifkan saat akan memindai QR e-tiket.
                            </p>
                            <button type="button" id="btn-start-camera" class="lawu-btn lawu-btn-secondary">
                                <i class="bi bi-camera" aria-hidden="true"></i>
                                <span>Aktifkan Kamera Webcam</span>
                            </button>
                        </div>

                        <!-- Live Camera Reader Target -->
                        <div id="reader" class="rounded-3 overflow-hidden border bg-white d-none" style="width: 100%;"></div>
                    </div>

                    <!-- Manual / Hardware Scanner Form -->
                    <form id="form-scanner" action="{{ route('admin.scanTicket') }}" method="POST" class="pt-3 border-top" style="border-color: var(--lawu-border) !important;">
                        @csrf
                        <label for="qr_data" class="lawu-label">Input / Scan Manual Kode Tiket</label>
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <div class="lawu-input-group flex-grow-1">
                                <span class="lawu-input-addon" aria-hidden="true"><i class="bi bi-upc-scan"></i></span>
                                <input type="text" name="qr_data" id="qr_data" class="lawu-mono" placeholder="Arahkan scanner ke tiket..." required autofocus autocomplete="off">
                            </div>
                            <button type="submit" class="lawu-btn lawu-btn-primary flex-shrink-0" id="btn-scan">
                                <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                <span>Proses Scan Tiket</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Pengaturan Kuota -->
        <div class="col-lg-6">
            <div class="lawu-card h-100 d-flex flex-column">
                <div class="lawu-card-header">
                    <div class="d-flex align-items-center gap-3">
                        <div class="lawu-icon-badge sm lawu-icon-amber" aria-hidden="true">
                            <i class="bi bi-sliders"></i>
                        </div>
                        <div>
                            <h2 class="lawu-card-title">Pengaturan Kuota</h2>
                            <p class="lawu-card-subtitle">Atur batas maksimal pendaki harian jalur Cemoro Kandang</p>
                        </div>
                    </div>
                </div>

                <div class="lawu-card-body d-flex flex-column justify-content-between flex-grow-1">
                    <form action="{{ route('admin.settings.quota.update') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        <div>
                            <label for="tanggal_kuota" class="lawu-label">Tanggal Spesifik <span class="fw-normal" style="color: var(--lawu-text-muted);">(Opsional)</span></label>
                            <div class="lawu-input-group">
                                <span class="lawu-input-addon" aria-hidden="true"><i class="bi bi-calendar3"></i></span>
                                <input type="date" class="lawu-mono" id="tanggal_kuota" name="tanggal">
                            </div>
                        </div>

                        <div>
                            <label for="daily_quota" class="lawu-label">Batas Maksimal Kuota</label>
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <div class="lawu-input-group flex-grow-1">
                                    <span class="lawu-input-addon" aria-hidden="true"><i class="bi bi-people"></i></span>
                                    <input type="number" class="lawu-mono fw-semibold" id="daily_quota" name="daily_quota" value="{{ $dailyQuota }}" min="0" required>
                                </div>
                                <button class="lawu-btn lawu-btn-primary px-4 flex-shrink-0" type="submit">
                                    <i class="bi bi-check-lg" aria-hidden="true"></i>
                                    <span>Update</span>
                                </button>
                            </div>
                        </div>

                        <div class="lawu-alert lawu-alert-info mb-0 mt-1" style="font-size: 0.8125rem;">
                            <i class="bi bi-info-circle-fill mt-1 flex-shrink-0" style="color: var(--lawu-accent);" aria-hidden="true"></i>
                            <span>Kosongkan tanggal untuk mengubah default kuota harian. Isi tanggal tertentu untuk mengatur kuota khusus pada hari tersebut.</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Grid: Latest Transactions + Quick Actions & SOP -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="lawu-card h-100">
                <div class="lawu-card-header">
                    <div>
                        <h2 class="lawu-card-title">Transaksi Terbaru</h2>
                        <p class="lawu-card-subtitle">5 pendaftaran terakhir yang masuk ke sistem</p>
                    </div>
                    <a href="{{ route('admin.pendaftar') }}" class="lawu-btn lawu-btn-secondary lawu-btn-sm">
                        <span>Lihat Semua</span>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="lawu-table">
                        <thead>
                            <tr>
                                <th>Kode TRX</th>
                                <th>Ketua Rombongan</th>
                                <th>Tgl Naik</th>
                                <th>Jml Org</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftarTerbaru as $trx)
                                <tr>
                                    <td>
                                        <span class="lawu-code-badge">
                                            {{ 'PD' . str_pad($trx->id, 3, '0', STR_PAD_LEFT) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold" style="color: var(--lawu-text);">{{ $trx->nama_ketua }}</div>
                                        <div class="lawu-mono" style="font-size: 0.78rem; color: var(--lawu-text-muted);">{{ $trx->telp_ketua }}</div>
                                    </td>
                                    <td class="lawu-mono" style="font-size: 0.84rem; color: var(--lawu-text-secondary);">
                                        {{ \Carbon\Carbon::parse($trx->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="lawu-mono fw-semibold">
                                        {{ $trx->jumlah_orang }} <span class="fw-normal" style="font-family: var(--lawu-font-body); color: var(--lawu-text-muted);">Org</span>
                                    </td>
                                    <td>
                                        @if($trx->status == 'Sudah Dibayar')
                                            <span class="lawu-badge lawu-badge-info"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Sudah Dibayar</span>
                                        @elseif($trx->status == 'Pending')
                                            <span class="lawu-badge lawu-badge-amber"><i class="bi bi-clock-history" aria-hidden="true"></i> Menunggu Bayar</span>
                                        @elseif($trx->status == 'Sedang Mendaki')
                                            <span class="lawu-badge lawu-badge-trail"><i class="bi bi-compass-fill" aria-hidden="true"></i> Sedang Mendaki</span>
                                        @elseif($trx->status == 'Selesai')
                                            <span class="lawu-badge lawu-badge-success"><i class="bi bi-check-all" aria-hidden="true"></i> Selesai</span>
                                        @elseif($trx->status == 'Hangus')
                                            <span class="lawu-badge lawu-badge-stone"><i class="bi bi-slash-circle" aria-hidden="true"></i> Hangus</span>
                                        @elseif($trx->status == 'Dibatalkan' || $trx->status == 'deny' || $trx->status == 'expire' || $trx->status == 'cancel')
                                            <span class="lawu-badge lawu-badge-rose"><i class="bi bi-x-circle-fill" aria-hidden="true"></i> Dibatalkan</span>
                                        @else
                                            <span class="lawu-badge lawu-badge-stone">{{ $trx->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5" style="color: var(--lawu-text-muted);">
                                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                                        <div class="fw-semibold" style="color: var(--lawu-text);">Belum ada pendaftaran terbaru</div>
                                        <div class="small mt-1">Transaksi pendakian yang baru masuk akan tampil di sini.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-4">
            <!-- Aksi Cepat -->
            <div class="lawu-card">
                <div class="lawu-card-header">
                    <h2 class="lawu-card-title">Aksi Cepat</h2>
                </div>
                <div class="p-2 d-flex flex-column gap-1">
                    <a href="{{ route('admin.pendaftar') }}" class="lawu-quick-item">
                        <div class="lawu-icon-badge sm lawu-icon-success" aria-hidden="true">
                            <i class="bi bi-box-arrow-in-right"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold" style="font-size: 0.875rem;">Validasi Check-In</div>
                            <div style="font-size: 0.78rem; color: var(--lawu-text-muted);">Konfirmasi pendaki naik jalur</div>
                        </div>
                        <i class="bi bi-chevron-right" style="color: var(--lawu-text-muted); font-size: 0.8rem;" aria-hidden="true"></i>
                    </a>

                    <a href="{{ route('admin.pendaftar') }}" class="lawu-quick-item">
                        <div class="lawu-icon-badge sm lawu-icon-amber" aria-hidden="true">
                            <i class="bi bi-box-arrow-right"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold" style="font-size: 0.875rem;">Validasi Check-Out</div>
                            <div style="font-size: 0.78rem; color: var(--lawu-text-muted);">Konfirmasi pendaki turun aman</div>
                        </div>
                        <i class="bi bi-chevron-right" style="color: var(--lawu-text-muted); font-size: 0.8rem;" aria-hidden="true"></i>
                    </a>

                    <a href="{{ route('admin.daftarMember') }}" class="lawu-quick-item">
                        <div class="lawu-icon-badge sm lawu-icon-pine" aria-hidden="true">
                            <i class="bi bi-search"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold" style="font-size: 0.875rem;">Cari Data Pendaki</div>
                            <div style="font-size: 0.78rem; color: var(--lawu-text-muted);">Database member terdaftar</div>
                        </div>
                        <i class="bi bi-chevron-right" style="color: var(--lawu-text-muted); font-size: 0.8rem;" aria-hidden="true"></i>
                    </a>

                    <a href="{{ route('admin.news.index') }}" class="lawu-quick-item">
                        <div class="lawu-icon-badge sm lawu-icon-stone" aria-hidden="true">
                            <i class="bi bi-newspaper"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold" style="font-size: 0.875rem;">Kelola Informasi</div>
                            <div style="font-size: 0.78rem; color: var(--lawu-text-muted);">Berita & peringatan jalur</div>
                        </div>
                        <i class="bi bi-chevron-right" style="color: var(--lawu-text-muted); font-size: 0.8rem;" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <!-- SOP Keamanan Basecamp -->
            <div class="lawu-card" style="background-color: var(--lawu-accent-soft); border-color: var(--lawu-accent-border);">
                <div class="lawu-card-body">
                    <div class="d-flex align-items-start gap-3">
                        <div class="lawu-icon-badge sm" style="background-color: var(--lawu-accent); color: #FFFFFF;" aria-hidden="true">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div>
                            <h2 class="lawu-card-title mb-1" style="color: var(--lawu-accent); font-size: 0.9375rem;">SOP Keamanan Basecamp</h2>
                            <p class="mb-0" style="font-size: 0.8125rem; color: #134E3D; line-height: 1.55;">
                                Validasi KTP asli ketua rombongan dan periksa kelengkapan logistik sebelum tombol Check-In ditekan. Data pendaki aktif di gunung wajib terus dipantau.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Integrasi CDN html5-qrcode -->
    <script src="https://unpkg.com/html5-qrcode" defer></script>
    <script>
        function onScanSuccess(decodedText, decodedResult) {
            html5QrcodeScanner.clear().then(() => {
                document.getElementById('qr_data').value = decodedText;

                const btn = document.getElementById('btn-scan');
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Memproses...';
                btn.disabled = true;

                document.getElementById('form-scanner').submit();
            }).catch(error => {
                console.error("Gagal menghentikan scanner.", error);
            });
        }

        function onScanFailure(error) {
            // Normal scan miss while camera searches for QR
        }

        let html5QrcodeScanner;

        document.getElementById('btn-start-camera').addEventListener('click', function () {
            document.getElementById('scanner-init-area').classList.add('d-none');
            document.getElementById('reader').classList.remove('d-none');

            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader",
                { fps: 10, qrbox: { width: 250, height: 250 } },
                false
            );
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        });
    </script>
@endsection
