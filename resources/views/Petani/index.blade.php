@extends('layout')
@section('content')

<div class="pagetitle">
  <h1 class="fw-bold" style="color: rgb(15, 125, 15);">Data Petani</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item" style="color: rgb(15, 125, 15);"><a href='/dashboard'>Home</a></li>
      <li class="breadcrumb-item active" style="color: rgb(15, 125, 15);">Data Petani</li>
    </ol>
  </nav>
</div>
  
        <div class="row">
          <div class="col-lg-12">
            <div class="card shadow-lg rounded-2 cursor-pointer">
              <div class="card-body">
                @if ($errors->any())
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terjadi kesalahan saat input data:</strong>
                    <ul class="mb-0 mt-1">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                @endif
                @if (session('success'))
                  <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>{{ session('success') }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
                @endif

                <div class="d-flex flex-column align-items-end mt-4 mb-3 g-2">
                  <a href="{{ route('petani.create') }}"
                    class="btn btn-success btn-sm rounded-pill float-end d-flex align-items-center gap-2 shadow-sm fw-bold"
                    style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Data Petani
                  </a>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap">
                
                <form class="d-flex align-items-center gap-2 mb-1">
                  <div class="input-group" style="width: 200px;">
                    <input 
                      type="text" 
                      name="kata" 
                      class="form-control form-control-sm rounded-pill" 
                      placeholder="Cari data petani..." 
                      aria-label="Cari"
                      value="{{ request()->input('kata') }}"
                      style="border: 1px solid #28a745; color: #155724;"
                    >
                  </div>
                  <div class="col-auto">
                    <button type="submit"
                      class="btn btn-success btn-sm rounded-pill d-inline-flex align-items-center gap-2 shadow-sm"
                      style="background: linear-gradient(135deg, #28a745, #218838);">
                      <i class="bi bi-search"></i> Cari Data
                    </button>
                  </div>
                </form>
                
                 <a href="{{ route('petani.cetak') }}" class="btn btn-success btn-sm rounded-pill float-end d-flex align-items-center gap-2 shadow-sm fw-bold"
                      style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
                      <i class="bi bi-printer"></i> Cetak Data
                  </a>

                </div>
              </div>
                
                <div class="table-responsive">
                  <table class="table table-custom table-hover table-striped align-middle text-center">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Kode Petani</th>
                        <th>Foto Petani</th>
                        <th>Nama Petani</th>
                        <th>Gender</th>
                        <th>Alamat</th>
                        <th>No Handphone</th>
                        <th>Kelompok Petani</th>
                        @role('Admin')
                        <th>Action</th>
                        @endrole
                      </tr>
                    </thead>
                  <tbody>
                    @foreach($petanii as $petani)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $petani->kd_petani }}</td>
                      <td><img src="{{ url('/Foto_Petani/'.$petani->foto_petani)}}" class="img-thumbnail" width="400px"></td>
                      <td>{{ $petani->user->name }}</td>
                      <td>{{ $petani->gender }}</td>
                      <td>{{ $petani->alamat }}</td>
                      <td>{{ $petani->no_hp }}</td>
                      <td>{{ $petani->kel_petani }}</td>
                      @role('Admin')
                      <td>
                        <div class="d-flex">
                            <a href="{{ route('petani.edit',$petani->id_petani) }}" class="btn btn-success btn-sm rounded-pill me-2">Edit</a>
                            <form action="{{ route('petani.destroy',$petani->id_petani) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill" onclick="return confirm('Apakah Anda Ingin Menghapus Data ini?')">Hapus</button>
                            </form>
                        </div>
                    </td>
                    @endrole
                    </tr>
                    @endforeach
                  </tbody>
                 </table>
              </div>
            </div>
          </div>
        </div>
      </section>
  
  <style>
  .table-custom {
    border-collapse: separate !important;
    border-spacing: 0 8px; 
    width: 100%;
  }

  .table-custom th,
  .table-custom td {
    padding: 12px 16px !important;
    vertical-align: middle;
    background-color: #fff;
    border: 1px solid #dee2e6;
  }

  .table-custom th {
    background-color: #d4edda;
    color: #155724;
    font-weight: 700;
    text-align: center;
  }

  .table-custom img {
    border-radius: 0.5rem;
  }

  .table-custom .btn {
    min-width: 70px;
  }
</style>

    @endsection