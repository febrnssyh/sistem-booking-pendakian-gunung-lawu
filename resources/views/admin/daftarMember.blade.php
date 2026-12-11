@extends('component.layoutAdmin')

@section('title', 'Data Pendaki')

@section('content')
    <div class="lawu-page-header">
        <div>
            <h1 class="lawu-page-title">Daftar Member Pendaki</h1>
            <p class="lawu-page-subtitle">Kelola dan verifikasi database seluruh pendaki yang terdaftar di sistem.</p>
        </div>
        <div class="lawu-date-chip">
            <i class="bi bi-people-fill" aria-hidden="true"></i>
            <span class="lawu-mono fw-semibold" style="color: var(--lawu-text);">{{ $members->count() }}</span>
            <span>Member Terdaftar</span>
        </div>
    </div>

    @if (session('success'))
        <div class="lawu-alert lawu-alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup notifikasi"></button>
        </div>
    @endif

    <div class="lawu-card overflow-hidden">
        <div class="table-responsive">
            <table id="datatablesSimple" class="lawu-table">
                <thead>
                    <tr>
                        <th>Kode Member</th>
                        <th>Profil Pendaki</th>
                        <th>Kontak & Identitas</th>
                        <th class="text-center">Tgl Terdaftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $member)
                        <tr>
                            <td>
                                <span class="lawu-code-badge">
                                    {{ 'P' . str_pad($member->id, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="fw-semibold" style="color: var(--lawu-text);">{{ $member->name }}</span>
                                    @if(!$member->is_active)
                                        <span class="lawu-badge lawu-badge-amber">Belum Aktif</span>
                                    @endif
                                </div>
                                <div style="font-size: 0.8rem; color: var(--lawu-text-muted); margin-top: 2px;">
                                    {{ $member->jenis_kelamin ?: '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1" style="font-size: 0.825rem;">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-vcard" style="color: var(--lawu-text-muted); width: 15px;" aria-hidden="true"></i>
                                        <span class="lawu-mono" style="color: var(--lawu-text);">{{ $member->nomor_ktp ?: '-' }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-envelope" style="color: var(--lawu-text-muted); width: 15px;" aria-hidden="true"></i>
                                        <span style="color: var(--lawu-text-secondary);">{{ $member->email }}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-telephone" style="color: var(--lawu-text-muted); width: 15px;" aria-hidden="true"></i>
                                        <span class="lawu-mono" style="color: var(--lawu-text-secondary);">{{ $member->no_HP ?: '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center lawu-mono" style="font-size: 0.825rem; color: var(--lawu-text-secondary);">
                                {{ $member->created_at->format('d M Y') }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.editMember', $member->id) }}" class="lawu-btn lawu-btn-secondary lawu-btn-sm">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const tableEl = document.getElementById('datatablesSimple');
            if (tableEl && typeof simpleDatatables !== 'undefined') {
                new simpleDatatables.DataTable(tableEl, {
                    labels: {
                        placeholder: "Cari nama, kode, NIK, atau email...",
                        perPage: "baris per halaman",
                        noRows: "Belum ada data member pendaki.",
                        noResults: "Tidak ada pendaki yang cocok dengan pencarian.",
                        info: "Menampilkan {start}–{end} dari {rows} pendaki"
                    }
                });
            }
        });
    </script>
@endsection
