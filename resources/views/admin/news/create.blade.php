@extends('component.layoutAdmin')

@section('title', 'Tambah Berita Baru')

@section('content')
    <div class="lawu-page-header">
        <div>
            <h1 class="lawu-page-title">Tambah Berita Baru</h1>
            <p class="lawu-page-subtitle">Publikasikan informasi terbaru ke halaman utama Gunung Lawu.</p>
        </div>
        <a href="{{ route('admin.news.index') }}" class="lawu-btn lawu-btn-secondary lawu-btn-sm">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="lawu-alert lawu-alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <strong>Periksa kembali input Anda</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    <div class="lawu-card">
        <div class="lawu-card-body p-4">
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color: var(--lawu-border) !important;">
                    <div class="lawu-icon-badge sm lawu-icon-pine" aria-hidden="true">
                        <i class="bi bi-newspaper"></i>
                    </div>
                    <div>
                        <h2 class="lawu-card-title">Informasi Utama</h2>
                        <p class="lawu-card-subtitle">Lengkapi judul, kategori, tanggal tayang, dan isi berita</p>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label for="title" class="lawu-label">Judul Berita / Informasi <span style="color: var(--lawu-rose-text);">*</span></label>
                        <input type="text" class="lawu-input" id="title" name="title" value="{{ old('title') }}"
                            placeholder="Contoh: Penutupan Jalur Cemoro Kandang" required>
                    </div>
                    <div class="col-md-4">
                        <label for="type" class="lawu-label">Kategori / Tipe <span style="color: var(--lawu-rose-text);">*</span></label>
                        <select class="lawu-select" id="type" name="type" required>
                            <option value="Pengumuman" {{ old('type') == 'Pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                            <option value="Peringatan" {{ old('type') == 'Peringatan' ? 'selected' : '' }}>Peringatan</option>
                            <option value="Info Rute" {{ old('type') == 'Info Rute' ? 'selected' : '' }}>Info Rute</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="published_date" class="lawu-label">Tanggal Tayang <span style="color: var(--lawu-rose-text);">*</span></label>
                        <input type="date" class="lawu-input lawu-mono" id="published_date" name="published_date"
                            value="{{ old('published_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-8">
                        <label for="image" class="lawu-label">Gambar Utama (Thumbnail)</label>
                        <input class="lawu-input" type="file" id="image" name="image" accept="image/jpeg, image/png, image/jpg">
                        <div class="mt-1" style="font-size: 0.78rem; color: var(--lawu-text-muted);">
                            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Maksimal 2MB (JPG, JPEG, PNG). Digunakan sebagai thumbnail di halaman depan.
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="content" class="lawu-label">Isi Konten <span style="color: var(--lawu-rose-text);">*</span></label>
                    <textarea class="lawu-textarea" id="content" name="content" rows="8" placeholder="Tulis rincian informasi di sini..." required>{{ old('content') }}</textarea>
                </div>

                <div class="pt-4 border-top d-flex flex-wrap gap-2 justify-content-end" style="border-color: var(--lawu-border) !important;">
                    <a href="{{ route('admin.news.index') }}" class="lawu-btn lawu-btn-secondary">Batal</a>
                    <button type="submit" class="lawu-btn lawu-btn-primary px-4">
                        <i class="bi bi-send-check" aria-hidden="true"></i>
                        <span>Publikasikan Berita</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
