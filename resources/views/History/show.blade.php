@extends('layout')

@section('content')
<div class="pagetitle">
  <h1 class="fw-bold" style="color:rgb(15,125,15);">
      History Lahan Panen – {{ $lahan->kd_lahan }}
  </h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="/dashboard" style="color:rgb(15,125,15);">Home</a></li>
      <li class="breadcrumb-item">
         <a href="{{ route('historylahan.index') }}" style="color:rgb(15,125,15);">
           Histori Lahan
         </a>
      </li>
      <li class="breadcrumb-item active" style="color:rgb(15,125,15);">
         {{ $lahan->kd_lahan }}
      </li>
    </ol>
  </nav>
</div>

<table class="table table-bordered mt-3 shadow-lg rounded-4 cursor-pointer">
  <thead class="table-success text-center">
    <tr>
      <th>Komoditas</th>
      <th>Jumlah Panen</th>
    </tr>
  </thead>
  <tbody>
    @foreach($rekap as $r)
      <tr class="text-center">
        <td>{{ $r->jenis_komoditas }}</td>
        <td>{{ $r->total_panen }}×</td>
      </tr>
    @endforeach
  </tbody>
</table>

<table class="table table-hover table-striped mt-4 shadow-lg rounded-4 cursor-pointer">
  <thead class="table-success text-center">
    <tr>
      <th>#</th><th>Komoditas</th><th>Tanam</th>
      <th>Panen</th><th>Produksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($lahan->harvests as $loopIdx => $h)
      <tr class="text-center">
        <td>{{ $loopIdx + 1 }}</td>
        <td>{{ $h->jenis_komoditas }}</td>
        <td>{{ \Carbon\Carbon::parse($h->tgl_penanaman)->format('d‑m‑Y') }}</td>
        <td>{{ \Carbon\Carbon::parse($h->tgl_panen)->format('d‑m‑Y') }}</td>
        <td>{{ number_format($h->jumlah,0,',','.') }} {{ $h->satuan }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

<p class="mt-2"><strong>Total panen:</strong> {{ $lahan->harvests->count() }} kali</p>

@endsection
