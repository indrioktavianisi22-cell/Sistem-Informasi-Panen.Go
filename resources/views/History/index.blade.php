@extends('layout')

@section('content')
<div class="pagetitle mb-3">
  <h1 class="fw-bold" style="color:rgb(15,125,15);">Cari Histori Lahan Panen</h1>
  <nav>
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="/dashboard" style="color:rgb(15,125,15);">Home</a></li>
      <li class="breadcrumb-item active" style="color:rgb(15,125,15);">Histori Lahan</li>
    </ol>
  </nav>
</div>

<form method="GET" action="{{ route('historylahan.index') }}" class="row g-3 mb-4">

<div class="input-group mb-3" style="max-width: 600px;">

  <input type="text"
         name="kd_lahan"
         class="form-control form-control-sm rounded-start-pill @error('kd_lahan') is-invalid @enderror"
         placeholder="Masukkan Kode Lahan"
         value="{{ old('kd_lahan', $kdLahan) }}"
         style="border:1px solid #28a745; color:#155724;">
         
   @error('kd_lahan')
    <div class="text-danger small mt-1">{{ $message }}</div>
   @enderror

  <button type="submit"
          class="btn btn-success rounded-end-pill"
          style="width: 120px;">
     Cari
  </button>

</div>

</form>

{{-- ===== HASIL PENCARIAN ===== --}}
@if($lahan)
  {{-- Jika lahan ditemukan, langsung alihkan ke halaman detail --}}
  {{-- Atau Anda bisa hapus redirect di controller dan tampilkan tabel di sini --}}
  <script>window.location = "{{ route('historylahan.show', $lahan->kd_lahan) }}";</script>
@elseif($kdLahan)
  <div class="alert alert-warning">
    Kode lahan <strong>{{ $kdLahan }}</strong> tidak ditemukan.
  </div>
@endif
@endsection
