@extends('layout')
@section('content')

<div class="container">
<div class ="card row col-md-8 mb-4 mx-auto">
    <div class="card-body">
      <h5 class="card-title text-center fw-bold mb-4" style="color: green; font-family: 'Nunito', sans-serif;">Form Edit Data Petani</h5>
      
      <form class="user" method="POST" action="{{ route('petani.update', $petani->id_petani) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="kd_petani" class="form-label fw-bold" style="color: green;">Kode Petani</label>
            <input type="text" class="form-control rounded-pill @error('kd_petani') is-invalid @enderror" id="kd_petani" name="kd_petani" value="{{ $petani->kd_petani }}">
           @error('kd_petani')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
          </div>

           <div class="col-md-6">
            <label for="name" class="form-label fw-bold" style="color: green;"">Nama Petani</label>
            <input type="text" class="form-control rounded-pill @error('name') is-invalid @enderror" id="name" name="name" value="{{ $petani->user->name }}">
          @error('name')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
          </div>
        </div>

         <div class="row mb-4">
          <div class="col-md-6">
            <label for="email" class="form-label fw-bold" style="color: green;"">Email Petani</label>
            <input type="text" class="form-control rounded-pill @error('email') is-invalid @enderror" id="email" name="email" value="{{ $petani->user->email }}">
          @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror
          </div>

          <div class="col-md-6">
            <label for="alamat" class="form-label fw-bold" style="color: green;">Alamat</label>
            <input type="text" class="form-control rounded-pill @error('alamat') is-invalid @enderror" id="alamat" name="alamat" value="{{ $petani->alamat }}">
           @error('alamat')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror 
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="kel_petani" class="form-label fw-bold" style="color: green;">Kelompok Petani</label>
            <input type="text" class="form-control rounded-pill @error('kel_petani') is-invalid @enderror" id="kel_petani" name="kel_petani" value="{{ $petani->kel_petani }}">
          @error('kel_petani')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror 
          </div>
       
          <div class="col-md-6">
            <label for="no_hp" class="form-label fw-bold" style="color: green;">No Handphone</label>
            <input type="text" class="form-control rounded-pill @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ $petani->no_hp }}">
          @error('no_hp')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror 
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-6">
            <label for="foto_petani" class="form-label fw-bold" style="color: green;">Upload Foto</label>
            <input type="file" class="form-control rounded-pill @error('foto_petani') is-invalid @enderror" id="foto_petani" name="foto_petani">
          @error('foto_petani')
            <div class="text-danger small mt-1">{{ $message }}</div>
          @enderror 
          </div>
       
          <div class="col-md-6">
            <label class="form-label fw-bold" style="color: green;">Gender</label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gender" id="gender_l" value="Laki-laki">
              <label class="form-check-label" for="gender_l">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="gender" id="gender_p" value="Perempuan">
              <label class="form-check-label" for="gender_p">Perempuan</label>
            </div>
             @error('gender')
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
          <input type="submit" class="btn rounded-pill fw-bold" style="background-color: #28a745; color: white;" value="Update Data">
        </div>
      </div>
  </form>
</div> 
</div> 
</div> 
@endsection

