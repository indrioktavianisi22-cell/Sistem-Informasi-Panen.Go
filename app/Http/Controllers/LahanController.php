<?php

namespace App\Http\Controllers;
use App\Models\Lahan;
use App\Models\User;
use App\Models\Petani;
use Illuminate\Http\Request;
use DB;

class LahanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kata = $request->input('kata');

        $lahann = Lahan::with('user.petani')
            ->where(function($query) use ($kata) {
                if (!empty($kata)) {
                    $query->where('kd_lahan', 'like', '%' . $kata . '%')
                        ->orWhere('lokasi_lahan', 'like', '%' . $kata . '%')
                        ->orWhere('status_kepemilikan', 'like', '%' . $kata . '%')
                        ->orWhereHas('user', function($q) use ($kata) {
                            $q->where('name', 'like', '%' . $kata . '%');
                        })
                        ->orWhereHas('user.petani', function($q) use ($kata) {
                            $q->where('kel_petani', 'like', '%' . $kata . '%');
                        });
                }
            })
            ->orderBy('created_at', 'asc')
            ->paginate(20);
        return view('lahan.index', compact('lahann'))->with('i', (request()->input('page',1)-1)*20);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $petani = DB::table('tbl_petani')
                    ->join('users', 'tbl_petani.user_id', '=', 'users.id')
                    ->select('tbl_petani.user_id', 'users.name', 'tbl_petani.kel_petani')
                    ->get();

        // Ambil kelompok tani unik dari tbl_petani
        $lokasi = DB::table('tbl_petani')
            ->select('kel_petani')
            ->distinct()
            ->get();

        return view('lahan.create', compact('petani', 'lokasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kd_lahan' => 'required',
            'user_id' => 'required',
            'luas_lahan' => 'required',
            'lokasi_lahan' => 'required',
            'status_kepemilikan' => 'required',
            'foto_lahan' => 'required',
        ]);
        $file = $request->file('foto_lahan');
        $nama_file = time()."_". $file->getClientOriginalName();
        $tujuan_upload = "Foto_Lahan";
        $file->move($tujuan_upload,$nama_file);

        Lahan::create([
            'kd_lahan' => $request->kd_lahan,
            'user_id' =>$request->user_id,
            'luas_lahan' => $request->luas_lahan,
            'lokasi_lahan' => $request->lokasi_lahan,
            'status_kepemilikan' => $request->status_kepemilikan,
            'foto_lahan'  => $nama_file,
        ]);
       
        return redirect()->route('lahan.index')->with('success','Data Lahan Berhasil Disimpan');
    }   

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $lahan = Lahan::findOrFail($id);
        $petani = Petani::with('user')->get();
        return view('lahan.edit', compact('lahan', 'petani'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lahan $lahan)
    {
        $request->validate([
            'kd_lahan' => 'required',
            'user_id' => 'required',
            'luas_lahan' => 'required',
            'lokasi_lahan' => 'required',
            'status_kepemilikan' => 'required',
            'foto_lahan' => 'required',
        ]);

        if ($request->file('foto_lahan')) {
            if (file_exists(public_path('Foto_Lahan/'.$lahan->foto_lahan))) {
                unlink(public_path('Foto_Lahan/'.$lahan->foto_lahan));
            }
            $file = $request->file('foto_lahan');
            $nama_file = time()."_". $file->getClientOriginalName();
            $tujuan_upload = "Foto_Lahan";
            $file->move($tujuan_upload, $nama_file);

            $lahan->update(array_merge($request->except('foto_lahan'), ['foto_lahan' => $nama_file]));
        
        $lahan->update([
            'kd_lahan' => $request->kd_lahan,
            'user_id' =>$request->user_id,
            'luas_lahan' => $request->luas_lahan,
            'lokasi_lahan' => $request->lokasi_lahan,
            'status_kepemilikan' => $request->status_kepemilikan,
            'foto_lahan'  => $nama_file,
        ]);
    } else {
        $lahan->update($request->except('foto_lahan'));
    }
        return redirect()->route('lahan.index')->with('success','Data Lahan Berhasil Dirubah');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lahan $lahan)
    {
        $fotoPath = public_path('Foto_Lahan/' . $lahan->foto_lahan);
        if (is_file($fotoPath)) {
        unlink($fotoPath);
        }
        $lahan->delete();
        return redirect()->route('lahan.index')->with('success', 'Data Lahan Berhasil Dihapus');
    }

    public function cetakLahan(Request $request)
    {
        $query = Lahan::query();

        if($request->filled('created_at') && $request->filled('updated_at')) {
        $query->whereBetween('created_at', [
            $request->created_at,
            $request->updated_at
        ]);
        }

        $lahan = $query->get();

        return view('lahan.cetak', compact('lahan'));
    }
}