@extends('layout')
@section('content')

<div class="pagetitle mb-3">
  <h1 class="fw-bold text-success">Monitoring Kondisi Pertanian</h1>
  <nav>
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href='/dashboard' class="text-success">Home</a></li>
      <li class="breadcrumb-item active text-success">Monitoring</li>
    </ol>
  </nav>
</div>

<div class="row">
  <div class="col-lg-12">
    <div class="card shadow-lg rounded-2 cursor-pointer">
      <div class="card-body">

        @if($message = Session::get('success'))
          <div class="alert alert-success">
            <p class="mb-0">{{ $message }}</p>
          </div>
        @endif

        <form action="{{ route('monitoring.index') }}" method="GET">
          <div class="row align-items-end mt-4 mb-4 gx-2 gy-2">
            <div class="col-auto">
              <input type="date" name="dari" class="form-control form-control-sm rounded-pill"
                value="{{ request('dari') }}" style="border: 1px solid #28a745; color: #155724;">
            </div>
            <div class="col-auto">
              <input type="date" name="sampai" class="form-control form-control-sm rounded-pill"
                value="{{ request('sampai') }}" style="border: 1px solid #28a745; color: #155724;">
            </div>
            <div class="col-auto">
              <button type="submit"
                class="btn btn-success btn-sm rounded-pill d-inline-flex align-items-center gap-2 shadow-sm"
                style="background: linear-gradient(135deg, #28a745, #218838);">
                <i class="bi bi-search"></i> Cari
              </button>
            </div>

            @role('Admin')
            <div class="col-auto ms-auto">
              <a href="{{ route('monitoring.create') }}"
                class="btn btn-success btn-sm rounded-pill d-inline-flex align-items-center gap-2 shadow-sm fw-bold"
                style="background: linear-gradient(135deg, #28a745, #218838);">
                <i class="bi bi-plus-circle-fill"></i> Catat Kondisi Pertanian
              </a>
            </div>
            @endrole
          </div>
        </form>

        @foreach($monitor as $jenis => $data)
          <div class="mb-5">
            <h5 class="fw-bold text-success mt-4 mb-3">{{ ucfirst($jenis) }}</h5>
            <div class="table-responsive">
              <table class="table table-custom align-middle text-center">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>Aktivitas</th>
                    <th>Lokasi</th>
                    <th>Luas (m²)</th>
                    <th>Suhu</th>
                    <th>Kelembapan</th>
                    <th>pH Tanah</th>
                    <th>Detail</th>
                    @role('Admin') <th>Action</th> @endrole
                  </tr>
                </thead>
                <tbody>
                  @foreach($data as $monitoring)
                    <tr>
                      <td>{{ \Carbon\Carbon::parse($monitoring->tanggal)->format('d M Y') }}</td>
                      <td>{{ $monitoring->aktivitas }}</td>
                      <td>{{ $monitoring->lokasi_lahan }}</td>
                      <td>{{ $monitoring->luas_lahan }}</td>
                      <td>
                        <span class="badge rounded-pill 
                          {{ $monitoring->suhu_udara > 35 ? 'bg-danger' : ($monitoring->suhu_udara < 20 ? 'bg-warning text-dark' : 'bg-success') }}">
                          {{ $monitoring->suhu_udara }}°C
                        </span>
                      </td>
                      <td>
                        <span class="badge rounded-pill 
                          {{ $monitoring->kelembapan_tanah < 30 ? 'bg-warning text-dark' : ($monitoring->kelembapan_tanah > 70 ? 'bg-danger' : 'bg-success') }}">
                          {{ $monitoring->kelembapan_tanah }}%
                        </span>
                      </td>
                      <td>
                        <span class="badge rounded-pill 
                          {{ $monitoring->ph_tanah < 5.5 ? 'bg-danger' : ($monitoring->ph_tanah < 6.5 ? 'bg-warning text-dark' : 'bg-success') }}">
                          {{ $monitoring->ph_tanah }}
                        </span>
                      </td>
                      <td>
                        <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button"
                          data-bs-toggle="collapse" data-bs-target="#detail{{ $monitoring->id_monitoring }}">
                          Lihat
                        </button>
                        <div class="collapse text-start mt-2" id="detail{{ $monitoring->id_monitoring }}">
                          <strong>Catatan:</strong> {{ $monitoring->catatan ?? '-' }}<br>
                          <strong>Saran:</strong> {{ $monitoring->saran ?? '-' }}
                        </div>
                      </td>

                      @role('Admin')
                      <td>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                          <a href="{{ route('monitoring.edit',$monitoring->id_monitoring) }}"
                            class="btn btn-success btn-sm rounded-pill">Edit</a>
                          <form action="{{ route('monitoring.destroy',$monitoring->id_monitoring) }}" method="POST"
                            onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill">Hapus</button>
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
        @endforeach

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

  .table-custom .btn {
    min-width: 70px;
  }

  .collapse {
    background-color: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
  }
</style>

@endsection
