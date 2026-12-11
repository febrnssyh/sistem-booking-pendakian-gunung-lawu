@extends('component.layoutAdmin')

@section('title', 'Kelola Berita')

@section('content')
    <div class="lawu-page-header">
        <div>
            <h1 class="lawu-page-title">Manajemen Informasi Publik</h1>
            <p class="lawu-page-subtitle">Kelola pengumuman, peringatan cuaca, dan informasi rute pendakian Gunung Lawu.</p>
        </div>
        <a href="{{ route('admin.news.create') }}" class="lawu-btn lawu-btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tulis Berita Baru</span>
        </a>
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
            <table class="lawu-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 120px;">Thumbnail</th>
                        <th>Judul & Kategori</th>
                        <th style="width: 150px;">Tgl Publish</th>
                        <th class="text-end" style="width: 130px;">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $key => $item)
                        <tr>
                            <td class="lawu-mono" style="color: var(--lawu-text-muted);">{{ $key + 1 }}</td>
                            <td>
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}"
                                        alt="Thumbnail {{ $item->title }}"
                                        width="96" height="60"
                                        style="width: 96px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid var(--lawu-border); display: block;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center"
                                        style="width: 96px; height: 60px; border-radius: 8px; background-color: var(--lawu-surface-muted); border: 1px dashed var(--lawu-border-strong); color: var(--lawu-text-muted); font-size: 0.75rem;">
                                        <i class="bi bi-image me-1" aria-hidden="true"></i>Kosong
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold mb-1" style="color: var(--lawu-text); font-size: 0.9375rem;">
                                    {{ Str::limit($item->title, 58) }}
                                </div>
                                @if($item->type == 'Pengumuman')
                                    <span class="lawu-badge lawu-badge-info">{{ $item->type }}</span>
                                @elseif($item->type == 'Peringatan')
                                    <span class="lawu-badge lawu-badge-rose">{{ $item->type }}</span>
                                @else
                                    <span class="lawu-badge lawu-badge-trail">{{ $item->type }}</span>
                                @endif
                            </td>
                            <td class="lawu-mono" style="font-size: 0.825rem; color: var(--lawu-text-secondary);">
                                {{ \Carbon\Carbon::parse($item->published_date)->format('d M Y') }}
                            </td>
                            <td class="text-end text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('admin.news.edit', $item->id) }}"
                                        class="lawu-btn lawu-btn-secondary lawu-btn-icon"
                                        title="Edit Berita"
                                        aria-label="Edit berita {{ $item->title }}">
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="lawu-btn lawu-btn-danger-soft lawu-btn-icon"
                                            title="Hapus Berita"
                                            aria-label="Hapus berita {{ $item->title }}">
                                            <i class="bi bi-trash3" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-newspaper fs-1 d-block mb-2" style="color: var(--lawu-border-strong);" aria-hidden="true"></i>
                                <div class="fw-semibold mb-1">Belum ada informasi publik</div>
                                <p class="small mb-3" style="color: var(--lawu-text-muted);">Klik tombol "Tulis Berita Baru" untuk mempublikasikan pengumuman atau info jalur.</p>
                                <a href="{{ route('admin.news.create') }}" class="lawu-btn lawu-btn-primary lawu-btn-sm">
                                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                    <span>Tulis Berita Baru</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
