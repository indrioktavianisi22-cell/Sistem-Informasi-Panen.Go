<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Petani Desa Astapada, Tengah Tani, Cirebon</title>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 30px;
            background-color: #fff;
        }

        .no-print {
            margin-bottom: 20px;
        }

        .breadcrumb {
            padding: 0;
            margin-bottom: 10px;
            font-size: 14px;
            list-style: none;
        }

        .breadcrumb li {
            display: inline;
            color: #28a745;
        }

        .breadcrumb li + li:before {
            content: " / ";
            color: #28a745;
        }

        .fw-bold {
            font-weight: bold;
        }

        .text-success {
            color: #28a745;
        }

        .form-label {
            font-weight: 600;
            font-size: 13px;
        }

        .img-thumbnail {
            max-width: 70px;
            height: auto;
            border-radius: 6px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 13px;
        }

        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: center;
        }

        .table thead th {
            background-color: #d4edda;
            color: #155724;
        }

        .periode-cetak {
            margin-top: 10px;
            font-size: 14px;
            font-weight: 600;
        }

        @media print {
            body {
                margin: 0;
            }

            .no-print {
                display: none !important;
            }

            #laporan {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                padding: 0;
                margin: 0;
            }

            table, th, td {
                border: 1px solid black !important;
            }

            th {
                background-color: #d4edda !important;
                color: #155724 !important;
            }

        }
    </style>
</head>
<body @if(request('print') == 'true') onload="window.print()" @endif>

    <div class="no-print">
        <nav>
            <ol class="breadcrumb">
                <li><a href="{{ url()->previous() }}" class="text-success">Home</a></li>
                <li>Laporan Data Petani</li>
            </ol>
        </nav>

        <form method="GET" action="{{ route('petani.cetak') }}" class="row gy-2 gx-3 align-items-center">
            <div style="display: inline-block; margin-right: 10px;">
                <label class="form-label">Dari Tanggal:</label><br>
                <input type="date" name="created_at" value="{{ request('created_at') }}" class="form-control form-control-sm rounded-pill">
            </div>
            <div style="display: inline-block; margin-right: 10px;">
                <label class="form-label">Sampai Tanggal:</label><br>
                <input type="date" name="updated_at" value="{{ request('updated_at') }}" class="form-control form-control-sm rounded-pill">
            </div>
            <div style="display: inline-block; margin-top: 22px;">
                <button type="submit" class="btn btn-success btn-sm rounded-pill">
                    <i class="bi bi-search"></i> Tampilkan
                </button>
                @if(request('created_at') && request('updated_at'))
                <a href="{{ route('petani.cetak', array_merge(request()->all(), ['print' =>'true'])) }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                    <i class="bi bi-printer"></i> Cetak
                </a>
                @endif
            </div>
        </form>
    </div>

    <div id="laporan">
        <h3 class="fw-bold text-success">Laporan Data Petani</h3>

        @if(request('print') == 'true' && request('created_at') && request('updated_at'))
            <div class="periode-cetak">
                Periode: {{ \Carbon\Carbon::parse(request('created_at'))->translatedFormat('d F Y') }} s.d.
                {{ \Carbon\Carbon::parse(request('updated_at'))->translatedFormat('d F Y') }}
            </div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Petani</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Alamat</th>
                    <th>No HP</th>
                    <th>Kelompok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petani as $key => $data)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $data->kd_petani }}</td>
                    <td><img src="{{ url('/Foto_Petani/'.$data->foto_petani) }}" class="img-thumbnail" alt="Foto"></td>
                    <td>{{ $data->user->name }}</td>
                    <td>{{ $data->gender }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td>{{ $data->no_hp }}</td>
                    <td>{{ $data->kel_petani }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-muted">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>


@if(request('print') == 'true')
<script>
    window.onload = function() {
        window.print();
    };
</script>
@endif
