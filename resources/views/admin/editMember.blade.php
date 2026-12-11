@extends('component.layoutAdmin')

@section('title', 'Edit Member Pendaki')

@section('content')
    <div class="lawu-page-header">
        <div>
            <h1 class="lawu-page-title">Edit Member Pendaki</h1>
            <p class="lawu-page-subtitle">Perbarui data profil dan identitas pendaki <span class="lawu-code-badge ms-1">{{ 'P' . str_pad($member->id, 3, '0', STR_PAD_LEFT) }}</span></p>
        </div>
        <a href="{{ route('admin.daftarMember') }}" class="lawu-btn lawu-btn-secondary lawu-btn-sm">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    @if(session('success'))
        <div class="lawu-alert lawu-alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="lawu-alert lawu-alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div class="flex-grow-1">
                <strong>Gagal menyimpan perubahan</strong>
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
            <form action="{{ route('admin.updateMember', $member->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Section 1: Data Identitas -->
                <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color: var(--lawu-border) !important;">
                    <div class="lawu-icon-badge sm lawu-icon-pine" aria-hidden="true">
                        <i class="bi bi-person-vcard"></i>
                    </div>
                    <div>
                        <h2 class="lawu-card-title">Data Identitas</h2>
                        <p class="lawu-card-subtitle">Dokumen pengenal resmi yang digunakan saat validasi basecamp</p>
                    </div>
                </div>

                <div class="row g-3 mb-5">
                    <div class="col-md-4">
                        <label for="jenis_identitas" class="lawu-label">Jenis Identitas</label>
                        <select id="jenis_identitas" name="jenis_identitas" class="lawu-select" required>
                            <option value="KTP" {{ $member->jenis_identitas == 'KTP' ? 'selected' : '' }}>KTP</option>
                            <option value="SIM" {{ $member->jenis_identitas == 'SIM' ? 'selected' : '' }}>SIM</option>
                            <option value="Paspor" {{ $member->jenis_identitas == 'Paspor' ? 'selected' : '' }}>Paspor</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="nomor_ktp" class="lawu-label">Nomor Identitas</label>
                        <input type="text" id="nomor_ktp" class="lawu-input lawu-mono" name="nomor_ktp" value="{{ $member->nomor_ktp }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="lampiran_ktp" class="lawu-label">Update Lampiran KTP <span class="fw-normal" style="color: var(--lawu-text-muted);">(Opsional)</span></label>
                        <input type="file" id="lampiran_ktp" class="lawu-input" name="lampiran_ktp" accept=".jpg,.png,.jpeg">
                        @if($member->lampiran_ktp)
                            <div class="mt-1" style="font-size: 0.78rem; color: var(--lawu-text-muted);">
                                <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Kosongkan jika tidak ingin mengubah lampiran saat ini.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Section 2: Data Pribadi -->
                <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color: var(--lawu-border) !important;">
                    <div class="lawu-icon-badge sm lawu-icon-success" aria-hidden="true">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <div>
                        <h2 class="lawu-card-title">Data Pribadi</h2>
                        <p class="lawu-card-subtitle">Informasi kontak, kontak darurat, dan data fisik pendaki</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="lawu-label">Nama Lengkap</label>
                        <input type="text" id="name" class="lawu-input" name="name" value="{{ $member->name }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="email" class="lawu-label">Email</label>
                        <input type="email" id="email" class="lawu-input" name="email" value="{{ $member->email }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_lahir" class="lawu-label">Tanggal Lahir</label>
                        <input type="date" id="tanggal_lahir" class="lawu-input lawu-mono" name="tanggal_lahir" value="{{ $member->tanggal_lahir }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="jenis_kelamin" class="lawu-label">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="lawu-select" required>
                            <option value="Laki-laki" {{ $member->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ $member->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="no_HP" class="lawu-label">Nomor HP</label>
                        <input type="text" id="no_HP" class="lawu-input lawu-mono" name="no_HP" value="{{ $member->no_HP }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="no_telp_darurat" class="lawu-label">No. Telepon Darurat</label>
                        <input type="text" id="no_telp_darurat" class="lawu-input lawu-mono" name="no_telp_darurat" value="{{ $member->no_telp_darurat }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="berat_badan" class="lawu-label">Berat Badan (kg)</label>
                        <input type="number" id="berat_badan" class="lawu-input lawu-mono" name="berat_badan" value="{{ $member->berat_badan }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="tinggi_badan" class="lawu-label">Tinggi Badan (cm)</label>
                        <input type="number" id="tinggi_badan" class="lawu-input lawu-mono" name="tinggi_badan" value="{{ $member->tinggi_badan }}" required>
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="lawu-label">Alamat Lengkap</label>
                        <textarea id="alamat" class="lawu-textarea" name="alamat" rows="3" required>{{ $member->alamat }}</textarea>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-top d-flex flex-wrap gap-2 justify-content-end" style="border-color: var(--lawu-border) !important;">
                    <a href="{{ route('admin.daftarMember') }}" class="lawu-btn lawu-btn-secondary">Batal</a>
                    <button type="submit" class="lawu-btn lawu-btn-primary px-4">
                        <i class="bi bi-check2" aria-hidden="true"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
