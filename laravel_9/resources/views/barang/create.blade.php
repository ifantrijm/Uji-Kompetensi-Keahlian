<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary">
        <a class="nav-link text-light ms-5" href="/barang">Barang</a>
        <a class="nav-link text-light ms-5" href="/transaksi">Transaksi</a>
        <a class="nav-link text-light ms-5 ms-auto mx-5" href="{{ route('logout') }}">Logout {{ session('key.0.nama') }} </a>
    </nav>

    <div class="container alert alert-info mt-5">
        <h1 class="text-center">Tambah Barang</h1>
        <form action="{{ route('barang.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input class="form-control mb-3" type="text" name="kode_barang" placeholder="Kode Barang" required>
            <input class="form-control mb-3" type="text" name="nama" placeholder="Nama" required>
            <input class="form-control mb-3" type="number" name="harga" placeholder="Harga" required>
            <input class="form-control mb-3" type="number" name="stok" placeholder="Stok" required>
            <input class="form-control mb-3" type="text" name="spesifikasi" placeholder="Spesifikasi" required>
            <input class="form-control mb-3" type="file" name="gambar" placeholder="" required>
            <button class="form-control btn btn-primary" type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>