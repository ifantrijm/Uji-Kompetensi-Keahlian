<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class BarangController extends Controller
{

    public function __construct()
    {
        $this->middleware(function($request, $next){
            if (!session()->has('key')){
                return redirect('/');
            }
            return $next($request);
        });
    }

    public function index()
    {
        //
        if (session()->has('key')) {
            $barangs = Barang::all();
            return view('barang.index', compact('barangs'));
        } else {
            return redirect('/');
        }
    }


    public function create()
    {
        return view('barang.create');
    }


    public function store(Request $request)
    {
        $gambar = $request->file('gambar')->store('images', 'public');
        $input = $request->all();
        $input["gambar"] =  "$gambar";

        Barang::create($input);
        return redirect()->route('barang.index');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $barang = Barang::find($id);
        return view('barang.edit', compact('barang'));
    }


    public function update(Request $request, $id)
    {
        $gambar = $request->file('gambar')->store('images', 'public');
        $input = $request->all();
        $input['gambar'] = "$gambar";

        $barang = Barang::find($id);
        $barang->update($input);
        return redirect()->route('barang.index');
    }


    public function destroy($id)
    {
        Barang::destroy($id);
        return redirect()->route('barang.index');
    }

    public function cari( Request $request )
    {
        $barangs = Barang::where("nama", "like", "%$request->cari%")->get();
        return view("barang.cari", compact('barangs'));
    }
}
