@extends('layout')
@section('content')

<div class="container">
  <div class="card row col-md-8 mb-4 mx-auto">
    <div class="card-body">
      <h5 class="card-title text-center fw-bold mb-4" style="color: green; font-family: 'Nunito', sans-serif;">Form Edit Data Lahan</h5>
      
      <form class="user" method="POST" action="{{ route('lahan.update', $lahan->id_lahan) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="kd_lahan" class="form-label fw-bold" style="color: green;">Kode Lahan</label>
            <input type="text" class="form-control rounded-pill @error('kd_lahan') is-invalid @enderror" id="kd_lahan" name="kd_lahan" value="{{ $lahan->kd_lahan }}">
           @error('kd_lahan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="user_id" class="form-label fw-bold mb-4" style="color: green;">Nama Petani</label>
            <select class="form-control rounded-pill @error('user_id') is-invalid @enderror" name="user_id" id="user_id">
              <option disabled selected>~Pilih Nama Petani~</option>
              @foreach($petani as $p)
                <option value="{{ $p->user_id }}" {{ $p->user_id == $lahan->user_id ? 'selected' : '' }}>
                  {{ $p->user->name }}
                </option>
              @endforeach
            </select>
            @error('user_id')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="luas_lahan" class="form-label fw-bold" style="color: green;">Luas Lahan</label>
            <input type="text" class="form-control rounded-pill @error('luas_lahan') is-invalid @enderror" id="luas_lahan" name="luas_lahan" value="{{ $lahan->luas_lahan }}">
           @error('luas_lahan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="lokasi_lahan" class="form-label fw-bold mb-4" style="color: green;">Lokasi Lahan</label>
            <select class="form-control rounded-pill @error('lokasi_lahan') is-invalid @enderror" name="lokasi_lahan" id="lokasi_lahan">
              <option disabled selected>~Pilih Lokasi Lahan~</option>
              @foreach(collect($petani)->unique('kel_petani') as $p)
                <option value="{{ $p->kel_petani }}" {{ $p->kel_petani == $lahan->lokasi_lahan ? 'selected' : '' }}>
                  {{ $p->kel_petani }}
                </option>
              @endforeach
            </select>
            @error('lokasi_lahan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="status_kepemilikan" class="form-label fw-bold" style="color: green;">Status Kepemilikan</label>
            <select class="form-control rounded-pill @error('status_kepemilikan') is-invalid @enderror" id="status_kepemilikan" name="status_kepemilikan">
              <option disabled selected>~ Pilih Status ~</option>
              <option value="Sewa" {{ $lahan->status_kepemilikan == 'Sewa' ? 'selected' : '' }}>Sewa</option>
              <option value="Milik Sendiri" {{ $lahan->status_kepemilikan == 'Milik Sendiri' ? 'selected' : '' }}>Milik Sendiri</option>
            </select>
            @error('status_kepemilikan')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="col-md-6">
            <label for="foto_lahan" class="form-label fw-bold" style="color: green;">Upload Foto</label>
            <input type="file" class="form-control rounded-pill @error('foto_lahan') is-invalid @enderror" id="foto_lahan" name="foto_lahan">
           @error('foto_lahan')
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
