@extends('layout')
@section('content')

<div class="pagetitle">
  <h1 class="fw-bold" style="color: rgb(15, 125, 15);">Data Hasil Panen</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item" style="color: rgb(15, 125, 15);"><a href='/dashboard'>Home</a></li>
      <li class="breadcrumb-item active" style="color: rgb(15, 125, 15);">Data Hasil Panen</li>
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
                  @role('Admin')
                  <a href="{{ route('hasilpanen.create') }}"
                    class="btn btn-success btn-sm rounded-pill float-end d-flex align-items-center gap-2 shadow-sm fw-bold"
                    style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Hasil Panen
                  </a>
                  @endrole
                </div>

             <div class="d-flex justify-content-between align-items-center flex-wrap  mt-3">

                <form class="d-flex align-items-center gap-2 flex-wrap mt-2 md-0">
                  <div class="form-group" style="width: 150px;">
                    <input 
                      type="date" 
                      name="dari" 
                      class="form-control form-control-sm rounded-pill" 
                      placeholder="Dari" 
                      value="{{ request('dari') }}"
                      style="border: 1px solid #28a745; color: #155724;"
                    >
                  </div>
                  <div class="form-group" style="width: 150px;">
                    <input 
                      type="date" 
                      name="sampai" 
                      class="form-control form-control-sm rounded-pill" 
                      placeholder="Sampai" 
                      value="{{ request('sampai') }}"
                      style="border: 1px solid #28a745; color: #155724;"
                    >
                  </div>
                  <div class="col-auto">
                    <button type="submit"
                      class="btn btn-success btn-sm rounded-pill d-inline-flex align-items-center gap-2 shadow-sm"
                      style="background: linear-gradient(135deg, #28a745, #218838);">
                      <i class="bi bi-search"></i> Cari
                    </button>
                  </div>
                </form>

                 @role('Admin')
                   <a href="{{ route('hasilpanen.cetak') }}" class="btn btn-success btn-sm rounded-pill float-end d-flex align-items-center gap-2 shadow-sm fw-bold"
                    style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
                    <i class="bi bi-printer"></i> Cetak Data
                 </a>
                  @endrole
             </div>
              </div>
                
                <div class="table-responsive">
                  <table class="table table-custom table-hover table-striped align-middle text-center">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Kode Lahan</th>
                        <th>Jenis Komoditas</th>
                        <th>Jumlah</th>
                        <th>Satuan</th>
                        <th>Tanggal Penanaman</th>
                        <th>Tanggal Panen</th>
                        <th>Foto Hasil Panen</th>
                        @role('Admin')
                        <th>Action</th>
                        @endrole
                      </tr>
                    </thead>
                  <tbody>
                    @foreach($ahasilpanen as $hasilpanen)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $hasilpanen->kd_lahan }}</td>
                      <td>{{ $hasilpanen->jenis_komoditas }}</td>
                      <td>{{ $hasilpanen->jumlah }}</td>
                      <td>{{ $hasilpanen->satuan }}</td>
                      <td>{{ $hasilpanen->tgl_penanaman }}</td>
                      <td>{{ $hasilpanen->tgl_panen }}</td>
                      <td><img src="{{ url('/Foto_Hasilpanen/'.$hasilpanen->foto_hasilpanen)}}" class="img-thumbnail" width="150px"></td>
                      @role('Admin')
                      <td>
                        <div class="d-flex justify-content-center gap-2">
                          <a href="{{ route('hasilpanen.edit',$hasilpanen->id_hasilpanen) }}" class="btn btn-success btn-sm rounded-pill me-2"> Edit</a>
                           <form action="{{ route('hasilpanen.destroy',$hasilpanen->id_hasilpanen) }}" method="POST">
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