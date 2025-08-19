@extends('layout')
@section('content')

<div class="pagetitle">
  <h1 class="fw-bold text-success">Laporan Pengaduan Petani</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item text-success"><a href='/dashboard'>Home</a></li>
      <li class="breadcrumb-item active text-success">Laporan Pengaduan Petani</li>
    </ol>
  </nav>
</div>

<div class="row">
  <div class="col-12">
    <div class="card shadow-lg rounded-2 cursor-pointer">
      <div class="card-body">

        @if($message = Session::get('success'))
        <div class="alert alert-success">
          <p>{{ $message }}</p>
        </div>
        @endif

        <div class="d-flex justify-content-between align-items-center flex-wrap mt-4 mb-4 g-2">
          @role('Petani')
          <div class="mb-3 clearfix">
            <a href="{{ route('pengaduan.create') }}"
              class="btn btn-success btn-sm rounded-pill float-end d-flex align-items-center gap-2 shadow-sm"
              style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
              <i class="bi bi-plus-circle-fill"></i> Tambah Laporan Pengaduan
            </a>
          </div>
          @endrole
        </div>

          <div class="d-flex justify-content-between align-items-center flex-wrap mt-4 mb-4 g-2">

              @role('Admin')
              <a href="{{ route('pengaduan.cetak') }}"
                class="btn btn-success btn-sm rounded-pill d-flex align-items-center gap-2 shadow-sm"
                style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
                <i class="bi bi-printer"></i> Cetak Data
              </a>
              @endrole

              <form class="d-flex align-items-center gap-2 flex-wrap mt-2 mt-md-0" method="GET">
                <div class="form-group" style="min-width: 150px;">
                  <input 
                    type="date" 
                    name="dari" 
                    class="form-control form-control-sm rounded-pill" 
                    value="{{ request('dari') }}"
                    placeholder="Dari"
                    style="border: 1px solid #28a745; color: #155724;">
                </div>
                <div class="form-group" style="min-width: 150px;">
                  <input 
                    type="date" 
                    name="sampai" 
                    class="form-control form-control-sm rounded-pill" 
                    value="{{ request('sampai') }}"
                    placeholder="Sampai"
                    style="border: 1px solid #28a745; color: #155724;">
                </div>
                <div class="form-group">
                  <button 
                    type="submit" 
                    class="btn btn-success btn-sm rounded-pill d-flex align-items-center gap-2 shadow-sm fw-bold"
                    style="background: linear-gradient(135deg, #28a745, #218838); font-weight: 600;">
                    <i class="bi bi-search"></i> Cari Data
                  </button>
                </div>
              </form>
          </div>

        <div class="table-responsive">
          <table class="table table-custom table-hover table-striped align-middle text-center">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pengirim</th>
                <th>Isi Pengaduan</th>
                <th>Lokasi Lahan</th>
                <th>Foto Pendukung</th>
                <th>Status Tanggapan</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pengaduann as $pengaduan)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pengaduan->tgl_pengaduan }}</td>
                <td>{{ $pengaduan->nm_pengirim }}</td>
                <td>{{ $pengaduan->isi_pengaduan }}</td>
                <td>{{ $pengaduan->lokasi_lahan }}</td>
                <td>
                  <img src="{{ url('/Foto_Pengaduan/'.$pengaduan->foto_pendukung)}}" class="img-thumbnail" width="200px">
                </td>
                <td>
                  @role('Admin')
                  <form action="{{ route('pengaduan.updateStatus', $pengaduan->id_pengaduan) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status_tanggapan" onchange="this.form.submit()" class="form-select form-select-sm rounded-pill">
                      <option value="Menunggu" {{ $pengaduan->status_tanggapan == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                      <option value="Diproses" {{ $pengaduan->status_tanggapan == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                      <option value="Selesai" {{ $pengaduan->status_tanggapan == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                  </form>
                  @else
                  <span class="badge rounded-pill px-3 py-2 
                    {{ $pengaduan->status_tanggapan == 'Menunggu' ? 'bg-warning text-dark' : 
                      ($pengaduan->status_tanggapan == 'Diproses' ? 'bg-primary' : 'bg-success') }}">
                    {{ $pengaduan->status_tanggapan }}
                  </span>
                  @endrole
                </td>
                <td>
                   <div class="d-flex justify-content-center gap-2">
                           <form action="{{ route('pengaduan.destroy',$pengaduan->id_pengaduan) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill" onclick="return confirm('Apakah Anda Ingin Menghapus Data ini?')"> Hapus</button>
                          </form>
                        </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div> 

      </div>
    </div>
  </div>
</div>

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
