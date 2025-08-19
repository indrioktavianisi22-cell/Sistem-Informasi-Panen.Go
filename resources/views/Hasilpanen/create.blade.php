@extends('layout')
@section('content')

<div class="container">
<div class ="card row col-md-8 mb-4 mx-auto">
    <div class="card-body">
      <h5 class="card-title text-center fw-bold mb-4" style="color: green; font-family: 'Nunito', sans-serif;">Form Tambah Data Hasil Panen</h5>
      
      <form class="user" method="POST" action="{{ route('hasilpanen.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="kd_lahan" class="form-label fw-bold mb-4" style="color: green;">Kode Lahan</label>
            <select class="form-control rounded-pill @error('kd_lahan') is-invalid @enderror" name="kd_lahan" id="kd_lahan">
              <option disabled selected>~Pilih Kode Lahan~</option>
              @foreach($lahan as $lahann)
                <option value="{{ $lahann->kd_lahan }}">{{ $lahann->kd_lahan }}</option>
              @endforeach
            </select>
            @error('kd_lahan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

            <div class="col-md-6">
              <label for="jenis_komoditas" class="form-label fw-bold mb-4" style="color: green;">Jenis Komoditas</label>
              <input type="text" class="form-control rounded-pill @error('jenis_komoditas') is-invalid @enderror" id="jenis_komoditas" name="jenis_komoditas">
            @error('jenis_komoditas')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
              <label for="jumlah" class="form-label fw-bold mb-4" style="color: green;">Jumlah</label>
              <input type="text" class="form-control rounded-pill @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah">
            @error('jumlah')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>

            <div class="col-md-6">
              <label for="satuan" class="form-label fw-bold mb-4" style="color: green;">Satuan</label>
              <input type="text" class="form-control rounded-pill @error('satuan') is-invalid @enderror" id="satuan" name="satuan">
            @error('satuan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
              <label for="tgl_penanaman" class="form-label fw-bold mb-4" style="color: green;">Tanggal Penanaman</label>
              <input type="date" class="form-control rounded-pill @error('tgl_penanaman') is-invalid @enderror" id="tgl_penanaman" name="tgl_penanaman">
            @error('tgl_penanaman')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>

            <div class="col-md-6">
              <label for="tgl_panen" class="form-label fw-bold mb-4" style="color: green;">Tanggal Panen</label>
              <input type="date" class="form-control rounded-pill @error('tgl_panen') is-invalid @enderror" id="tgl_panen" name="tgl_panen">
            @error('tgl_panen')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-4">
            <label for="foto_hasilpanen" class="form-label fw-bold mb-4" style="color: green;">Upload Foto</label>
            <input type="file" class="form-control rounded-pill @error('foto_hasilpanen') is-invalid @enderror" id="foto_hasilpanen" name="foto_hasilpanen">
            @error('foto_hasilpanen')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>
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
