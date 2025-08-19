@extends('layout')
@section('content')

<div class="container">
  <div class="card row col-md-8 mb-4 mx-auto">
    <div class="card-body">
      <h5 class="card-title text-center fw-bold mb-4" style="color: green; font-family: 'Nunito', sans-serif;">
        Form Laporan Pengaduan
      </h5>

      <form class="user" method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
        @csrf

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="tgl_pengaduan" class="form-label fw-bold" style="color: green;">Tanggal Pengaduan</label>
            <input type="date" class="form-control rounded-pill @error('tgl_pengaduan') is-invalid @enderror" id="tgl_pengaduan" name="tgl_pengaduan" required>
          @error('tgl_pengaduan')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror 
          </div>

          <div class="col-md-6">
            <label for="nm_pengirim" class="form-label fw-bold" style="color: green;">Nama Pengirim</label>
            <input type="text" class="form-control rounded-pill @error('nm_pengirim') is-invalid @enderror" id="nm_pengirim" name="nm_pengirim" required>
          @error('nm_pengirim')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror 
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="isi_pengaduan" class="form-label fw-bold" style="color: green;">Isi Pengaduan</label>
            <textarea class="form-control rounded-pill @error('isi_pengaduan') is-invalid @enderror" id="isi_pengaduan" name="isi_pengaduan" rows="4" required></textarea>
           @error('isi_pengaduan')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
          </div>

          <div class="col-md-6">
            <label for="lokasi_lahan" class="form-label fw-bold" style="color: green;">Lokasi Lahan</label>
            <select class="form-control rounded-pill @error('lokasi_lahan') is-invalid @enderror" name="lokasi_lahan" id="lokasi_lahan" required>
              <option disabled selected value="">~Pilih Lokasi Lahan~</option>
              @foreach(collect($lahan)->unique('lokasi_lahan') as $p)
                <option value="{{ $p->lokasi_lahan }}">{{ $p->lokasi_lahan }}</option>
              @endforeach
            </select>
            @error('lokasi_lahan')
            <div class="text-danger small mt-1">{{ $message }}</div>
           @enderror
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="foto_pendukung" class="form-label fw-bold" style="color: green;">Upload Foto Pendukung</label>
            <input type="file" class="form-control rounded-pill @error('foto_pendukung') is-invalid @enderror" id="foto_pendukung" name="foto_pendukung" accept="image/*" required>
           @error('foto_pendukung')
            <div class="text-danger small mt-1">{{ $message }}</div>
           @enderror
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-12 text-center">
            <a href="{{ url()->previous() }}" class="btn rounded-pill fw-bold me-2" style="background-color: #dc3545; color: white;">
              Batal
            </a>
            <button type="submit" class="btn rounded-pill fw-bold" style="background-color: #28a745; color: white;">
              Simpan Data
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
