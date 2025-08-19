<?php

namespace App\Http\Controllers;

use App\Models\Monitoring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        $monitor = DB::table('tbl_monitoring')
            ->leftJoin('tbl_lahan', 'tbl_monitoring.lokasi_lahan', '=', 'tbl_lahan.lokasi_lahan')
            ->select('tbl_monitoring.*', 'tbl_lahan.lokasi_lahan')
            ->when($dari && $sampai, fn($q) => $q->whereBetween('tbl_monitoring.tanggal', [$dari, $sampai]))
            ->distinct('tbl_monitoring.id_monitoring')      // 🟢 baris unik per id_monitoring
            ->orderByDesc('tbl_monitoring.tanggal')
            ->get()
            ->groupBy('jenis_tanaman');

                return view('monitoring.index', [
                    'monitor' => $monitor,
                    'dari' => $dari,
                    'sampai' => $sampai,
                ]);
    }

    public function create()
    {
        $lahan = DB::table('tbl_lahan')->select('lokasi_lahan')->get();
        return view('monitoring.create', compact('lahan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'aktivitas' => 'required',
            'jenis_tanaman' => 'required',
            'lokasi_lahan' => 'required',
            'luas_lahan' => 'required|numeric',
            'suhu_udara' => 'required|numeric',
            'kelembapan_tanah' => 'required|numeric',
            'ph_tanah' => 'required|numeric',
        ]);

        // Parameter ideal tanaman
        $params = $this->getParameterTanaman($request->jenis_tanaman);

        [$catatan, $saran] = $this->analisisKondisi($request, $params);

        Monitoring::create([
            'tanggal' => $request->tanggal,
            'aktivitas' => $request->aktivitas,
            'jenis_tanaman' => $request->jenis_tanaman,
            'lokasi_lahan' => $request->lokasi_lahan,
            'luas_lahan' => $request->luas_lahan,
            'suhu_udara' => $request->suhu_udara,
            'kelembapan_tanah' => $request->kelembapan_tanah,
            'ph_tanah' => $request->ph_tanah,
            'catatan' => implode(', ', $catatan),
            'saran' => implode(' ', $saran),
        ]);

        return redirect()->route('monitoring.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $monitoring = Monitoring::findOrFail($id);
        $lahan = DB::table('tbl_lahan')->select('lokasi_lahan')->get();
        return view('monitoring.edit', compact('monitoring', 'lahan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'aktivitas' => 'required',
            'jenis_tanaman' => 'required',
            'lokasi_lahan' => 'required',
            'luas_lahan' => 'required|numeric',
            'suhu_udara' => 'required|numeric',
            'kelembapan_tanah' => 'required|numeric',
            'ph_tanah' => 'nullable|numeric',
        ]);

        $monitoring = Monitoring::findOrFail($id);

        $params = $this->getParameterTanaman($request->jenis_tanaman);
        [$catatan, $saran] = $this->analisisKondisi($request, $params);

        $monitoring->update([
            'tanggal' => $request->tanggal,
            'aktivitas' => $request->aktivitas,
            'jenis_tanaman' => $request->jenis_tanaman,
            'lokasi_lahan' => $request->lokasi_lahan,
            'luas_lahan' => $request->luas_lahan,
            'suhu_udara' => $request->suhu_udara,
            'kelembapan_tanah' => $request->kelembapan_tanah,
            'ph_tanah' => $request->ph_tanah,
            'catatan' => implode(', ', $catatan),
            'saran' => implode(' ', $saran),
        ]);

        return redirect()->route('monitoring.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $monitoring = Monitoring::where('id_monitoring', $id)->first();
        if ($monitoring) {
            $monitoring->delete();
            return redirect()->route('monitoring.index')->with('success', 'Data berhasil dihapus');
        }
        return redirect()->route('monitoring.index')->with('error', 'Data tidak ditemukan');
    }

    // Fungsi pendukung untuk parameter tanaman
    private function getParameterTanaman($jenis)
    {
        $jenis = strtolower($jenis);
        return [
            'jagung' => ['suhu' => [21, 32], 'kelembapan' => [50, 70], 'ph' => [5.5, 7.0]],
            'mentimun' => ['suhu' => [20, 30], 'kelembapan' => [60, 80], 'ph' => [5.5, 7.0]],
            'bayam' => ['suhu' => [16, 32], 'kelembapan' => [40, 70], 'ph' => [6.0, 7.5]],
            'kangkung' => ['suhu' => [20, 30], 'kelembapan' => [70, 90], 'ph' => [5.5, 7.0]],
            'kacang tanah' => ['suhu' => [25, 30], 'kelembapan' => [50, 70], 'ph' => [5.5, 6.5]],
            'kacang panjang' => ['suhu' => [22, 30], 'kelembapan' => [50, 70], 'ph' => [5.5, 6.8]],
            'padi' => ['suhu' => [24, 34], 'kelembapan' => [70, 90], 'ph' => [5.0, 6.5]],
            'ubi kayu' => ['suhu' => [25, 33], 'kelembapan' => [40, 60], 'ph' => [4.5, 7.0]],
            'mangga' => ['suhu' => [24, 30], 'kelembapan' => [50, 70], 'ph' => [5.5, 7.5]],
            'sawo' => ['suhu' => [25, 32], 'kelembapan' => [50, 80], 'ph' => [6.0, 7.5]],
            'pepaya' => ['suhu' => [21, 33], 'kelembapan' => [60, 85], 'ph' => [6.0, 6.5]],
        ][$jenis] ?? null;
    }

    // Fungsi analisis dan saran
    private function analisisKondisi($request, $param)
    {
        $catatan = [];
        $saran = [];

        if (!$param) {
            return [["Tanaman belum terdaftar dalam parameter ideal."], ["Lanjutkan pemantauan rutin."]];
        }

        if ($request->suhu_udara < $param['suhu'][0] || $request->suhu_udara > $param['suhu'][1]) {
            $catatan[] = "Suhu tidak ideal";
            $saran[] = $request->suhu_udara < $param['suhu'][0]
                ? "Gunakan plastik transparan atau tanam lebih siang."
                : "Gunakan paranet atau tempat teduh.";
        }

        if ($request->kelembapan_tanah < $param['kelembapan'][0] || $request->kelembapan_tanah > $param['kelembapan'][1]) {
            $catatan[] = "Kelembapan tidak ideal";
            $saran[] = $request->kelembapan_tanah < $param['kelembapan'][0]
                ? "Tingkatkan penyiraman atau tambahkan mulsa."
                : "Kurangi penyiraman dan pastikan drainase baik.";
        }

        if ($request->ph_tanah < $param['ph'][0] || $request->ph_tanah > $param['ph'][1]) {
            $catatan[] = "pH tanah tidak ideal";
            $saran[] = $request->ph_tanah < $param['ph'][0]
                ? "Gunakan kapur dolomit."
                : "Tambahkan belerang.";
        }

        if (empty($catatan)) {
            $catatan[] = "Kondisi baik dan sesuai.";
            $saran[] = "Lanjutkan pemantauan rutin.";
        }

        return [$catatan, $saran];
    }
}
