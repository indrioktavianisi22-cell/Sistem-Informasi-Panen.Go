<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        
        $created_at = $request->input('dari');
        $updated_at = $request->input('sampai');

        $pengaduann = DB::table('tbl_pengaduan')
            ->leftJoin('tbl_lahan', 'tbl_pengaduan.lokasi_lahan', '=', 'tbl_lahan.lokasi_lahan')
            ->select(
                'tbl_pengaduan.id_pengaduan',
                'tbl_pengaduan.tgl_pengaduan',
                'tbl_pengaduan.nm_pengirim',
                'tbl_pengaduan.isi_pengaduan',
                'tbl_pengaduan.lokasi_lahan',
                'tbl_pengaduan.foto_pendukung',
                'tbl_pengaduan.status_tanggapan'
            )
            ->when($created_at, fn($q) => $q->whereDate('tbl_pengaduan.created_at', '>=', $created_at))
            ->when($updated_at, fn($q) => $q->whereDate('tbl_pengaduan.created_at', '<=', $updated_at))
            ->distinct()
            ->get();

        return view('pengaduan.index', compact('pengaduann', 'created_at', 'updated_at'));
    }


     public function create()
    {
        $lahan = DB::table('tbl_lahan')->select('lokasi_lahan')->get();
        return view('pengaduan.create', compact('lahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_pengaduan' => 'required',
            'nm_pengirim' => 'required',
            'isi_pengaduan' => 'required', 
            'lokasi_lahan' => 'required',
            'foto_pendukung' => 'required',
        ]);

        $file = $request->file('foto_pendukung');
        $nama_file = time() . "_" . $file->getClientOriginalName();
        $tujuan_upload = "Foto_Pengaduan";
        $file->move(public_path($tujuan_upload), $nama_file);

        if (auth()->user()->hasRole('Admin')) {
            $data['status_tanggapan'] = $request->input('status_tanggapan');
        }

        Pengaduan::create([
            'tgl_pengaduan' => $request->tgl_pengaduan,
            'nm_pengirim' => $request->nm_pengirim,
            'isi_pengaduan' => $request->isi_pengaduan,
            'lokasi_lahan' => $request->lokasi_lahan,
            'foto_pendukung' => $nama_file,
            'status_tanggapan' => 'Belum Ditanggapi'
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Laporan Pengaduan Berhasil Ditambahkan');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_tanggapan' => 'required|string'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status_tanggapan = $request->input('status_tanggapan');
        $pengaduan->save();

        return redirect()->back()->with('success', 'Status tanggapan berhasil diperbarui.');
    }

     public function destroy(Pengaduan $pengaduan)
    {
        $fotoPath = public_path('Foto_Pengaduan/' . $pengaduan->foto_pengaduan);
        if (is_file($fotoPath)) {
        unlink($fotoPath);
        }
        $pengaduan->delete();
        return redirect()->route('pengaduan.index')->with('success', 'Data Pengaduan Berhasil Dihapus');
    }


    public function cetakPengaduan(Request $request)
    {
        $query = Pengaduan::query();

        if($request->filled('created_at') && $request->filled('updated_at')) {
        $query->whereBetween('created_at', [
            $request->created_at,
            $request->updated_at
        ]);
        }

        $pengaduan = $query->get();

        return view('pengaduan.cetak', compact('pengaduan'));
    }
}
