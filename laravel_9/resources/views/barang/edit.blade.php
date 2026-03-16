<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary">
        <a class="nav-link text-light ms-5" href="/barang">Barang</a>
        <a class="nav-link text-light ms-5" href="/transaksi">Transaksi</a>
        <a class="nav-link text-light ms-5 ms-auto mx-5" href="{{ route('logout') }}">Logout {{ session('key.0.nama') }}</a>
    </nav> 
    
    <div class="container alert alert-info mt-5">
        <h1 class="text-center">Edit Barang</h1>
        <form action="{{ route('barang.update',$barang->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input class="form-control mb-3" type="number" name="kode_barang" placeholder="Kode Barang" value="{{ $barang->kode_barang }}" required>
            <input class="form-control mb-3" type="text" name="nama" placeholder="Nama" value="{{ $barang->nama }}" required>
            <input class="form-control mb-3" type="number" name="harga" placeholder="Harga" value="{{ $barang->harga }}" required>
            <input class="form-control mb-3" type="number" name="stok" placeholder="Stok" value="{{ $barang->stok }}" required>
            <input class="form-control mb-3" type="text" name="spesifikasi" placeholder="Spesifikasi" value="{{ $barang->spesifikasi }}" required>
            <input class="form-control mb-3" type="file" name="gambar" placeholder="" value="{{ $barang->gambar }}" >
            <input class="form-control btn btn-primary" type="submit" value="simpan">
        </form>
    </div>
</body>
</html>         