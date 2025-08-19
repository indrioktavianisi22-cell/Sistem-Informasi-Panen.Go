@extends('layout')
@section('content')

<div class="container">
<div class ="card row col-md-8 mb-4 mx-auto">
    <div class="card-body">
      <h5 class="card-title text-center fw-bold mb-4" style="color: green; font-family: 'Nunito', sans-serif;">Edit Konten Informasi</h5>
      
      <form class="user" method="POST" action="{{ route('informasi.update', $informasi->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-4">
            <div class="col-md-6">
              <label for="judul" class="form-label fw-bold mb-4" style="color: green;">Judul</label>
              <input type="text" class="form-control rounded-pill @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ $informasi->judul }}">
            @error('judul')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
      
            <div class="col-md-6">
              <label for="deskripsi" class="form-label fw-bold mb-4" style="color: green;">Deskripsi</label>
              <input type="text" class="form-control rounded-pill @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" value="{{ $informasi->deskripsi }}">
            @error('deskripsi')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
        </div>

        <div class="row mb-4">
             <div class="col-md-6">
              <label for="link_video" class="form-label fw-bold mb-4" style="color: green;">Link Video</label>
              <input type="url" class="form-control rounded-pill @error('link_video') is-invalid @enderror" name="link_video" id="link_video" value="{{ $informasi->link_video }}">
            @error('link_video')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
        </div>

      <div class="row mb-4">
        <div class="col-12 text-center">
          <a href="{{ url()->previous() }}" class="btn rounded-pill fw-bold" style="background-color: #dc3545; color: white;">
            Batal
          </a>
          <input type="submit" class="btn rounded-pill fw-bold me-2" style="background-color: #28a745; color: white;" value="Simpan Data">
        </div>
      </div>
      </form>
    </div>
  </div>
</div>

@endsection