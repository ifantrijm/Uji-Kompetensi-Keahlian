<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\Barang;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function login (Request $request) 
    {
        $key = Petugas::where('username', $request->username)
                        ->where('password', $request->password)
                        ->get();
        
        if ($key ->isEmpty()) {
            return redirect('/');
        } else {
            session()->put('key', $key);
            $barangs = Barang::all();
            return view('barang.index', compact('barangs'));
        }
    }
        public function logout(){
            session()->flush();
            return redirect('/');
        }
}