<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function index()
    {
        return view('login', ['title'=>'login']);
    }
    public function authenticate(Request $request){
         $request->validate([
            'email'=> ['required','email'],
            'password'=> ['required']
        ]);
        $user = User::where('email', $request->email)->first();
        if($user){
            if(Hash::check($request->password, $user->password)){
                Auth::login($user);
                 return redirect()->route('dashboard')
                                  ->with('success', 'Login berhasil. Selamat datang, ' . $user->name . ':)');
            }

            return back()
                        ->with('loginError', 'Login gagal, cek kembali email dan password!')
                        ->withInput();
            }

            return back()
                        ->with('loginError', 'Akun dengan email tersebut tidak ditemukan.')
                        ->withInput();
                        
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
