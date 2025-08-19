<?php

namespace App\Http\Controllers;
use App\Models\Petani;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;

class PetaniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kata = $request->input('kata');
        $petanii = Petani::with('user');
        if (!empty($kata)) {
            $petanii->where('kd_petani', 'like', '%' . $kata . '%')
            ->orWhereHas('user', function($query) use ($kata){
                $query->where('name', 'like', '%' . $kata . '%');
            })
            ->orWhere('gender', 'like', '%' . $kata . '%')
            ->orWhere('alamat', 'like', '%' . $kata . '%')
            ->orWhere('no_hp', 'like', '%' . $kata . '%')
            ->orWhere('kel_petani', 'like', '%' . $kata . '%');
        }
        $petanii = $petanii->orderBy('created_at', 'asc')->paginate(20);
        return view('petani.index', compact('petanii'))->with('i', (request()->input('page', 1) - 1) * 20);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('petani.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kd_petani' => 'required',
            'foto_petani' => 'required',
            'name' => 'required',
            'gender' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
            'kel_petani' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        $file = $request->file('foto_petani');
        $nama_file = time()."_". $file->getClientOriginalName();
        $tujuan_upload = "Foto_Petani";
        $file->move($tujuan_upload,$nama_file);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        $user->assignRole('Petani');

        Petani::create([
            'user_id' => $user->id,
            'kd_petani' => $request->kd_petani,
            'foto_petani' => $nama_file,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'no_hp' => $request ->no_hp,
            'kel_petani'  => $request->kel_petani,
        ]);
       
        return redirect()->route('petani.index')->with('success','Data Petani Berhasil Disimpan');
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
    public function edit(Petani $petani)
    {
        
        return view('petani.edit', compact('petani'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Petani $petani)
{
    $request->validate([
        'kd_petani' => 'required',
        'foto_petani' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'name' => 'required',
        'gender' => 'required',
        'alamat' => 'required',
        'no_hp' => 'required',
        'kel_petani' => 'required',
        'email' => 'required|email',
    ]);

    if ($request->hasFile('foto_petani')) {
        if (file_exists(public_path('Foto_Petani/'.$petani->foto_petani))) {
            unlink(public_path('Foto_Petani/'.$petani->foto_petani));
        }
        $file = $request->file('foto_petani');
        $nama_file = time()."_". $file->getClientOriginalName();
        $file->move(public_path('Foto_Petani'), $nama_file);
        $petani->foto_petani = $nama_file;
    }

        $petani->kd_petani = $request->kd_petani;
        $petani->gender = $request->gender;
        $petani->alamat = $request->alamat;
        $petani->no_hp = $request->no_hp;
        $petani->kel_petani = $request->kel_petani;
        $petani->save();

    if ($petani->user) {
        $petani->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
    }

    return redirect()->route('petani.index')->with('success','Data Petani dan User Berhasil Diperbarui');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Petani $petani)
{
    $petani->delete(); 
    if ($petani->user) {
        $petani->user->delete(); 
    }

    return redirect()->route('petani.index')->with('success', 'Data Petani dan User Berhasil Dihapus');
}

    public function cetakPetani(Request $request)
    {
        $query = Petani::with('user');

        if($request->filled('created_at') && $request->filled('updated_at')) {
        $query->whereBetween('created_at', [
            $request->created_at,
            $request->updated_at
        ]);
    }

    $petani = $query->get();

    return view('petani.cetak', compact('petani'))->with('request', $request);
        
    }

}