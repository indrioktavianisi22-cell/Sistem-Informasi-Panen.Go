@extends('layout')
@section('content')

<div class="container">
<div class ="card row col-md-8 mb-4 mx-auto">
    <div class="card-body">
      <h5 class="card-title text-center fw-bold mb-4" style="color: green; font-family: 'Nunito', sans-serif;">Form Tambah Monitoring Aktivitas</h5>
      
      <form class="user" method="POST" action="{{ route('monitoring.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row mb-4">
            <div class="col-md-6">
              <label for="tanggal" class="form-label fw-bold mb-4" style="color: green;">Tanggal</label>
              <input type="date" class="form-control rounded-pill @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal">
              @error('tanggal')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
      
              <div class="col-md-6">
              <label for="aktivitas" class="form-label fw-bold mb-4" style="color: green;">Aktivitas</label>
              <input type="text" class="form-control rounded-pill @error('aktivitas') is-invalid @enderror" id="aktivitas" name="aktivitas">
              @error('aktivitas')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <label for="lokasi_lahan" class="form-label fw-bold mb-4" style="color: green;">Lokasi Lahan</label>
                <select class="form-control rounded-pill @error('lokasi_lahan') is-invalid @enderror" name="lokasi_lahan" id="lokasi_lahan">
                    <option disabled selected>~Pilih Lokasi Lahan~</option>
                    @foreach($lahan->unique('lokasi_lahan') as $lahan)
                        <option value="{{ $lahan->lokasi_lahan }}">{{ $lahan->lokasi_lahan }}</option>
                    @endforeach
                </select>
                @error('lokasi_lahan')
                 <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

           <div class="col-md-6">
            <label for="jenis_tanaman" class="form-label fw-bold mb-4" style="color: green;">Jenis Tanaman</label>
            <select name="jenis_tanaman" class="form-control rounded-pill @error('jenis_tanaman') is-invalid @enderror" required>
                <option value="" disabled selected>~Pilih Jenis Tanaman~</option>
                <option value="jagung">Jagung</option>
                <option value="mentimun">Mentimun</option>
                <option value="bayam">Bayam</option>
                <option value="kangkung">Kangkung</option>
                <option value="kacang tanah">Kacang Tanah</option>
                <option value="kacang panjang">Kacang Panjang</option>
                <option value="padi">Padi</option>
                <option value="ubi kayu">Ubi Kayu</option>
                <option value="mangga">Mangga</option>
                <option value="sawo">Sawo</option>
                <option value="pepaya">Pepaya</option>
            </select>
            @error('jenis_tanaman')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        </div>

         <div class="row mb-4">
            <div class="col-md-6">
              <label for="luas_lahan" class="form-label fw-bold mb-4" style="color: green;">Luas Lahan (m²)</label>
              <input type="number" step="0.1" name="luas_lahan" class="form-control rounded-pill @error('luas_lahan') is-invalid @enderror">
            @error('luas_lahan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>

             <div class="col-md-6">
              <label for="suhu_udara" class="form-label fw-bold mb-4" style="color: green;">Suhu Udara (°C)</label>
              <input type="number" step="0.1" name="suhu_udara" class="form-control rounded-pill @error('suhu_udara') is-invalid @enderror">
            @error('suhu_udara')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-md-6">
              <label for="kelembapan_tanah" class="form-label fw-bold mb-4" style="color: green;">Kelembapan Tanah (%)</label>
              <input type="number" step="0.1" name="kelembapan_tanah" class="form-control rounded-pill @error('kelembapan_tanah') is-invalid @enderror">
            @error('kelembapan_tanah')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>

             <div class="col-md-6">
              <label for="ph_tanah" class="form-label fw-bold mb-4" style="color: green;">pH Tanah (%)</label>
              <input type="number" step="0.1" name="ph_tanah" class="form-control rounded-pill @error('ph_tanah') is-invalid @enderror">
            @error('ph_tanah')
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
