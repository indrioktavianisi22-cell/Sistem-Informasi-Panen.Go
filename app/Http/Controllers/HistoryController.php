<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Hasilpanen;
use App\Models\Lahan;


class HistoryController extends Controller
{

    public function index(Request $request)
    {
        $kdLahan = $request->input('kd_lahan'); 
        $lahan   = null;
        $rekap   = collect();

        if ($kdLahan) {
            $lahan = Lahan::with(['harvests' => fn($q) => $q->orderByDesc('tgl_panen')])
                          ->where('kd_lahan', $kdLahan)
                          ->first();          

            if ($lahan) {
                $rekap = HasilPanen::select('jenis_komoditas', DB::raw('COUNT(*) AS total_panen'))
                          ->where('kd_lahan', $kdLahan)
                          ->groupBy('jenis_komoditas')
                          ->orderByDesc('total_panen')
                          ->get();
            }
        }

        return view('history.index', compact('kdLahan', 'lahan', 'rekap'));
    }

        public function show($kd_lahan)
    {
        $lahan = Lahan::with(['harvests' => fn($q) => $q->orderByDesc('tgl_panen')])
                      ->where('kd_lahan', $kd_lahan)
                      ->firstOrFail();

        $rekap = HasilPanen::select('jenis_komoditas', DB::raw('COUNT(*) AS total_panen'))
                  ->where('kd_lahan', $kd_lahan)
                  ->groupBy('jenis_komoditas')
                  ->orderByDesc('total_panen')
                  ->get();

        return view('history.show', compact('lahan', 'rekap'));
    }
}