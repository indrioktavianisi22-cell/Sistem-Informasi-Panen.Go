@extends('layout')

@section('content')
@php use Illuminate\Support\Str; @endphp

<div class="pagetitle mb-4">
    <h1 class="fw-bold text-success">Informasi Penyuluhan Pertanian</h1>
    <nav>
        <ol class="breadcrumb bg-white px-2 py-1 rounded">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none text-success">Dashboard</a></li>
            <li class="breadcrumb-item active text-success">Informasi Penyuluhan</li>
        </ol>
    </nav>
</div>

@if($message = Session::get('success'))
    <div class="alert alert-success shadow-sm rounded-pill text-center fw-semibold">
        {{ $message }}
    </div>
@endif

<div class="d-flex justify-content-end mb-5">
    @role('Admin')
    <a href="{{ route('informasi.create') }}"
        class="btn btn-success btn-sm rounded-pill d-inline-flex align-items-center gap-3 shadow-sm fw-bold"
        style="background: linear-gradient(135deg, #28a745, #218838);">
        <i class="bi bi-plus-circle-fill"></i> Tambah Konten
    </a>
    @endrole
</div>

<div class="row g-4">
    @forelse($informasi as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-lg rounded-4 hover-shadow position-relative">
                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title text-success text-center fw-bold mb-2" style="font-family: 'Nunito', sans-serif;" >
                        {{ $item->judul }}
                    </h5>

                    <p class="card-text text-muted small mb-3 text-justify">
                        <span class="short-description">{{ Str::limit($item->deskripsi, 120) }}</span>
                        <span class="full-description d-none">{{ $item->deskripsi }}</span>
                        <a href="javascript:void(0);" class="text-primary toggle-description">Lihat Selengkapnya</a>
                    </p>

                    @php
                        $videoId = null;
                        if (Str::contains($item->link_video, 'youtu.be/')) {
                            $videoId = Str::after($item->link_video, 'youtu.be/');
                        } elseif (Str::contains($item->link_video, 'watch?v=')) {
                            $videoId = Str::between($item->link_video, 'v=', '&') ?: Str::after($item->link_video, 'v=');
                        }
                    @endphp

                    @if($videoId)
                        <div class="ratio ratio-16x9 mb-3 rounded overflow-hidden">
                            <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                    class="rounded"
                                    title="Video Penyuluhan"
                                    allowfullscreen></iframe>
                        </div>
                    @endif

                    <div class="mt-auto d-flex justify-content-between">
                        @role('Admin')
                        <a href="{{ route('informasi.edit', $item->id) }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('informasi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">🗑️ Hapus</button>
                        </form>
                        @endrole
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center mt-4">
            <div class="alert alert-secondary rounded-pill py-3">
                Belum ada konten penyuluhan yang ditambahkan.
            </div>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-4">
    {{ $informasi->links() }}
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleLinks = document.querySelectorAll('.toggle-description');
        toggleLinks.forEach(link => {
            link.addEventListener('click', function () {
                const shortText = this.previousElementSibling.previousElementSibling;
                const fullText = this.previousElementSibling;

                shortText.classList.toggle('d-none');
                fullText.classList.toggle('d-none');
                this.textContent = fullText.classList.contains('d-none') ? 'Lihat Selengkapnya' : 'Sembunyikan';
            });
        });
    });
</script>
@endpush

@endsection
