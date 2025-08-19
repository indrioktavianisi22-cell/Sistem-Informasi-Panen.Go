@extends('layout')
@section('content')

<div class="container">
<div class ="card row col-md-8 mb-4 mx-auto">
    <div class="card-body">
      <h5 class="card-title text-center fw-bold mb-4" style="color: green; font-family: 'Nunito', sans-serif;">Form Edit Monitoring Aktivitas</h5>
      
      <form class="user" method="POST" action="{{ route('monitoring.update', $monitoring->id_monitoring) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-4">
            <div class="col-md-6">
              <label for="tanggal" class="form-label fw-bold mb-4" style="color: green;">Tanggal</label>
              <input type="date" class="form-control rounded-pill @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ $monitoring->tanggal }}">
             @error('tanggal')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
      
              <div class="col-md-6">
              <label for="aktivitas" class="form-label fw-bold mb-4" style="color: green;">Aktivitas</label>
              <input type="textarea" class="form-control rounded-pill @error('aktivitas') is-invalid @enderror" id="aktivitas" name="aktivitas" value="{{ $monitoring->aktivitas }}">
             @error('aktivitas')
                <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <label for="lokasi_lahan" class="form-label fw-bold mb-4" style="color: green;">Lokasi Lahan</label>
                <select class="form-control rounded-pill @error('lokasi_lahan') is-invalid @enderror" name="lokasi_lahan" id="lokasi_lahan" value="{{ $monitoring->lokasi_lahan }}">
                    <option disabled selected>~Pilih Lokasi Lahan~</option>
                   @foreach($lahan->unique('lokasi_lahan') as $item)
                        <option value="{{ $item->lokasi_lahan }}" 
                            {{ $monitoring->lokasi_lahan == $item->lokasi_lahan ? 'selected' : '' }}>
                            {{ $item->lokasi_lahan }}
                        </option>
                    @endforeach
                </select>
                @error('lokasi_lahan')
                 <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
              <label for="jenis_tanaman" class="form-label fw-bold mb-4" style="color: green;">Jenis Tanaman</label>
              <input type="text" class="form-control rounded-pill @error('jenis_tanaman') is-invalid @enderror" name="jenis_tanaman" value="{{ $monitoring->jenis_tanaman }}">
            @error('jenis_tanaman')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
        </div>

         <div class="row mb-4">
            <div class="col-md-6">
              <label for="luas_lahan" class="form-label fw-bold mb-4" style="color: green;">Luas Lahan (m²)</label>
              <input type="number" step="0.1" class="form-control rounded-pill @error('luas_lahan') is-invalid @enderror" name="luas_lahan"  value="{{ $monitoring->luas_lahan }}">
            @error('luas_lahan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>

             <div class="col-md-6">
              <label for="suhu_udara" class="form-label fw-bold mb-4" style="color: green;">Suhu Udara (°C)</label>
              <input type="number" step="0.1" class="form-control rounded-pill rounded-pill @error('suhu_udara') is-invalid @enderror" name="suhu_udara" value="{{ $monitoring->suhu_udara }}">
             @error('suhu_udara')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>
          </div>

          <div class="row mb-4">
            <div class="col-md-6">
              <label for="kelembapan_tanah" class="form-label fw-bold mb-4" style="color: green;">Kelembapan Tanah (%)</label>
              <input type="number" step="0.1" class="form-control rounded-pill rounded-pill @error('kelembapan_tanah') is-invalid @enderror" name="kelembapan_tanah" value="{{ $monitoring->kelembapan_tanah }}">
             @error('kelembapan_tanah')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
            </div>

             <div class="col-md-6">
              <label for="ph_tanah" class="form-label fw-bold mb-4" style="color: green;">pH Tanah (%)</label>
              <input type="number" step="0.1" class="form-control rounded-pill rounded-pill @error('ph_tanah') is-invalid @enderror" name="ph_tanah" value="{{ $monitoring->ph_tanah }}">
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
            <input type="submit" class="btn rounded-pill fw-bold" style="background-color: #28a745; color: white;" value="Update Data">
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection
