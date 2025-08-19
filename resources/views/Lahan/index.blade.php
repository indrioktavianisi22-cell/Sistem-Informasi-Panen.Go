@extends('layout')
@section('content')

<div class="pagetitle">
  <h1 class="fw-bold" style="color: rgb(15, 125, 15);">Data Lahan</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item" style="color: rgb(15, 125, 15);"><a href='/dashboard'>Home</a></li>
      <li class="breadcrumb-item active" style="color: rgb(15, 125, 15);">Data Lahan</li>
    </ol>
  </nav>
</div>
  
        <div class="row">
          <div class="col-lg-12">
            <div class="card shadow-lg rounded-2 cursor-pointer">
              <div class="card-body">
                @if($message = Session::get('success'))
                <div class="alert alert-success">
                 <p>{{ $message }}</p>
                </div>
                @endif

                <div class="d-flex flex-column align-items-end mt-4 mb-3 g-2">
                  <a href="{{ route('lahan.create') }}"
                    class="btn btn-success btn-sm rounded-pill float-end d-flex align-items-center gap-2 shadow-sm fw-bold"
                    style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Data Lahan
                  </a>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap">
                
                <form class="d-flex align-items-center gap-2 mb-1">
                  <div class="input-group" style="width: 200px;">
                    <input 
                      type="text" 
                      name="kata" 
                      class="form-control form-control-sm rounded-pill" 
                      placeholder="Cari data lahan..." 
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
                
                 <a href="{{ route('lahan.cetak') }}" class="btn btn-success btn-sm rounded-pill float-end d-flex align-items-center gap-2 shadow-sm fw-bold"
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
                        <th>Kode Lahan</th>
                        <th>Nama Petani</th>
                        <th>Luas Lahan (m²)</th>
                        <th>Lokasi Lahan</th>
                        <th>Status Kepemilikan</th>
                        <th>Foto Lahan</th>
                        @role('Admin')
                        <th>Action</th>
                        @endrole
                      </tr>
                    </thead>
                  <tbody>
                    @foreach($lahann as $lahan)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $lahan->kd_lahan }}</td>
                      <td>{{ $lahan->user->name }}</td>
                      <td>{{ $lahan->luas_lahan }}</td>
                      <td>{{ $lahan->lokasi_lahan }}</td>
                      <td>{{ $lahan->status_kepemilikan }}</td>
                      <td><img src="{{ url('/Foto_Lahan/'.$lahan->foto_lahan)}}" class="img-thumbnail" width="200px"></td>
                      @role('Admin')
                      <td>
                        <div class="d-flex justify-content-center gap-2">
                          <a href="{{ route('lahan.edit',$lahan->id_lahan) }}" class="btn btn-success btn-sm rounded-pill me-2"> Edit</a>
                           <form action="{{ route('lahan.destroy',$lahan->id_lahan) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill" onclick="return confirm('Apakah Anda Ingin Menghapus Data ini?')"> Hapus</button>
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