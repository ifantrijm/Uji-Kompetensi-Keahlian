<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Petugas;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{

    public function index()
    {
        if (session()->has('key')) {
            $transaksis =  Transaksi::all();
            return view('transaksi.index', compact('transaksis'));
        } else {
            return redirect('/');
        }      
    }


    public function create()
    {
        $barangs = Barang::all();
        $petugas = Petugas::first();

        return view('transaksi.create', compact('barangs', 'petugas'));
    }


    public function store(Request $request)
    {
        //
        Transaksi::create($request->all());
        return redirect()->route('transaksi.index');
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        //
    }

                      
    public function update(Request $request, $id)
    {
        //
    }

                  
    public function destroy($id)
    {
        //
        Transaksi::destroy($id);
        return redirect()->back();
    }
}
