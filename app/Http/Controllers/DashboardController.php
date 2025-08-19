<?php

namespace App\Http\Controllers;

use App\Models\Informasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $monitoring = DB::table('tbl_monitoring')
            ->select(
                'jenis_tanaman',
                DB::raw('DATE(tanggal) as tanggal'),
                DB::raw('AVG(suhu_udara)        as avg_suhu'),
                DB::raw('AVG(kelembapan_tanah) as avg_kelembapan'),
                DB::raw('AVG(ph_tanah)          as avg_ph')
            )
            ->groupBy('jenis_tanaman', DB::raw('DATE(tanggal)'))
            ->orderBy('tanggal')
            ->get();

        $dataSeriesPerTanaman = [];
        $tanggalPerTanaman    = [];
        foreach ($monitoring->pluck('jenis_tanaman')->unique() as $jenis) {
            $filtered                    = $monitoring->where('jenis_tanaman', $jenis)->sortBy('tanggal');
            $tanggalPerTanaman[$jenis]   = $filtered->pluck('tanggal')->values();
            $dataSeriesPerTanaman[$jenis] = [
                ['name' => 'Suhu Udara',       'data' => $filtered->pluck('avg_suhu')->map(fn ($v) => round($v, 2))->values()],
                ['name' => 'Kelembapan Tanah', 'data' => $filtered->pluck('avg_kelembapan')->map(fn ($v) => round($v, 2))->values()],
                ['name' => 'pH Tanah',         'data' => $filtered->pluck('avg_ph')->map(fn ($v) => round($v, 2))->values()],
            ];
        }

         $avgDataPerTanaman = DB::table('tbl_monitoring')
            ->select(
                'jenis_tanaman',
                DB::raw('ROUND(AVG(suhu_udara), 2) as suhu'),
                DB::raw('ROUND(AVG(kelembapan_tanah), 2) as kelembapan'),
                DB::raw('ROUND(AVG(ph_tanah), 2) as ph')
            )
            ->groupBy('jenis_tanaman')
            ->get()
            ->keyBy('jenis_tanaman');

        $rekapTanaman = DB::table('tbl_monitoring')
            ->select('jenis_tanaman', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis_tanaman')
            ->orderByDesc('total')
            ->get();

        $statistikBulanan = DB::table('tbl_monitoring')
            ->select(
                DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as bulan"),
                DB::raw("COUNT(*) as jumlah_monitoring")
            )
            ->groupBy('bulan')
            ->orderByDesc('bulan')
            ->get();

        $monitoringTerbaru = DB::table('tbl_monitoring')
            ->join('tbl_lahan', 'tbl_monitoring.lokasi_lahan', '=', 'tbl_lahan.kd_lahan')
            ->select('tbl_monitoring.*', 'tbl_lahan.lokasi_lahan')
            ->orderByDesc('tbl_monitoring.tanggal')
            ->limit(20)
            ->get();

        $statPerYear = DB::table('tbl_lahan')
            ->selectRaw('YEAR(created_at) AS tahun')
            ->selectRaw('SUM(luas_lahan)  AS total_luas')
            ->selectRaw('AVG(luas_lahan)  AS rata_luas')
            ->selectRaw('COUNT(*)         AS jumlah')
            ->groupByRaw('YEAR(created_at)')
            ->orderByDesc('tahun')
            ->get();

        $totalLahanHa      = DB::table('tbl_lahan')->sum('luas_lahan');
        $avgPerBlockHa     = DB::table('tbl_lahan')->avg('luas_lahan');
        $totalInputLahan   = DB::table('tbl_lahan')->count();

        $largestBlock = DB::table('tbl_lahan')
            ->select('lokasi_lahan', DB::raw('SUM(luas_lahan) as total_luas'))
            ->groupBy('lokasi_lahan')
            ->orderByDesc('total_luas')
            ->first();

        $summaryLahan = [
            'year'      => now()->year,
            'totalHa'   => $totalLahanHa,
            'avgHa'     => $avgPerBlockHa,
            'count'     => $totalInputLahan,
            'largest'   => $largestBlock?->lokasi_lahan ?? '-',
            'largestHa' => $largestBlock?->total_luas ?? 0,
        ];

        $jumlahPetani       = DB::table('tbl_petani')->count();
        $jumlahHasilpanen   = DB::table('tbl_hasil_panen')->count();
        $jumlahPengaduan    = DB::table('tbl_pengaduan')->count();
        $informasi          = Informasi::orderBy('created_at', 'desc')->paginate(6);

        return view('dashboard', compact(
            'dataSeriesPerTanaman',
            'tanggalPerTanaman',
            'avgDataPerTanaman',
            'jumlahPetani',
            'summaryLahan',          
            'jumlahHasilpanen',
            'jumlahPengaduan',
            'rekapTanaman',
            'statistikBulanan',
            'monitoringTerbaru',
            'statPerYear',
            'informasi'
        ));

    }
}
