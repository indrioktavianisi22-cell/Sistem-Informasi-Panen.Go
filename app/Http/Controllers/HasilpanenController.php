<?php

namespace App\Http\Controllers;

use App\Models\Hasilpanen;
use App\Models\Lahan;
use Illuminate\Http\Request;
use DB;

class HasilpanenController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');
        $ahasilpanen = DB::table('tbl_hasil_panen')
        ->join('tbl_lahan','tbl_lahan.kd_lahan','=','tbl_hasil_panen.kd_lahan')
        ->select('tbl_lahan.*', 'tbl_hasil_panen.*')
        ->when($dari,function($query,$dari){
            return $query->whereDate('tbl_hasil_panen.tgl_penanaman','>=',$dari);
        })
        ->when($sampai,function($query,$sampai){
            return $query->whereDate('tbl_hasil_panen.tgl_panen','<=',$sampai);
        })
        ->get();
        return view('hasilpanen.index', compact('ahasilpanen'));
    }

    public function create()
    {
        $lahan = DB::table('tbl_lahan')->select('kd_lahan')->get();
        return view('hasilpanen.create', compact('lahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_lahan' => 'required',
            'jenis_komoditas' => 'required',
            'jumlah' => 'required', 
            'satuan' => 'required',
            'tgl_penanaman' => 'required',
            'tgl_panen' => 'required',
            'foto_hasilpanen' => 'required',
        ]);

        $file = $request->file('foto_hasilpanen');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $tujuan_upload = "Foto_Hasilpanen";
        $file->move(public_path($tujuan_upload), $nama_file);

        Hasilpanen::create([
            'kd_lahan' => $request->kd_lahan,
            'jenis_komoditas' => $request->jenis_komoditas,
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'tgl_penanaman' => $request->tgl_penanaman,
            'tgl_panen' => $request->tgl_panen,
            'foto_hasilpanen' => $nama_file,
        ]);

        return redirect()->route('hasilpanen.index')->with('success', 'Data Hasil Panen Berhasil Disimpan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Hasilpanen $hasilpanen)
    {
        $lahan = Lahan::all();
        return view('hasilpanen.edit', compact('hasilpanen', 'lahan'));
    }

    public function update(Request $request, Hasilpanen $hasilpanen)
    {
        $request->validate([
            'kd_lahan' => 'required',
            'jenis_komoditas' => 'required',
            'jumlah' => 'required', 
            'satuan' => 'required',
            'tgl_penanaman' => 'required',
            'tgl_panen' => 'required',
            'foto_hasilpanen' => 'required',
        ]);

        if ($request->hasFile('foto_hasilpanen')) {
            // Hapus foto lama jika ada
            if (file_exists(public_path('Foto_Hasilpanen/' . $hasilpanen->foto_hasilpanen))) {
                unlink(public_path('Foto_Hasilpanen/' . $hasilpanen->foto_hasilpanen));
            }

            $file = $request->file('foto_hasilpanen');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $tujuan_upload = "Foto_Hasilpanen";
            $file->move(public_path($tujuan_upload), $nama_file);

            $hasilpanen->update([
                'kd_lahan' => $request->kd_lahan,
                'jenis_komoditas' => $request->jenis_komoditas,
                'jumlah' => $request->jumlah,
                'satuan' => $request->satuan,
                'tgl_penanaman' => $request->tgl_penanaman,
                'tgl_panen' => $request->tgl_panen,
                'foto_hasilpanen' => $nama_file,
            ]);
        } else {
            $hasilpanen->update($request->except('foto_hasilpanen'));
        }

        return redirect()->route('hasilpanen.index')->with('success', 'Data Hasil Panen Berhasil Dirubah');
    }

    public function destroy(Hasilpanen $hasilpanen)
    {
        $fotoPath = public_path('Foto_Hasilpanen/' . $hasilpanen->foto_hasilpanen);
        if (is_file($fotoPath)) {
            unlink($fotoPath);
        }
        $hasilpanen->delete();
        return redirect()->route('hasilpanen.index')->with('success', 'Data Hasil Panen Berhasil Dihapus');
    }

    public function cetakHasilpanen(Request $request)
    {
        $query = Hasilpanen::query();

        if($request->filled('created_at') && $request->filled('updated_at')) {
        $query->whereBetween('created_at', [
            $request->created_at,
            $request->updated_at
        ]);
        }

        $hasilpanen = $query->get();

        return view('hasilpanen.cetak', compact('hasilpanen'));
    }
}
