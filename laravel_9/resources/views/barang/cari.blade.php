<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cari Barang</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary">
        <a class="nav-link text-light ms-5" href="/barang">Barang</a>
        <a class="nav-link text-light ms-5" href="/transaksi">Transaksi</a>
        <a class="nav-link text-light ms-5 ms-auto mx-5" href="{{ route('logout') }}">Logout {{ session('key.0.nama') }}</a>
    </nav>

    <div class="container alert alert-info mt-5">
        <h1 class="text-center">Cari Barang</h1>
        <a class="col-md-3 btn btn-primary mb-3" href="{{ url('/barang/create') }}">Tambah Barang</a>
        <table class="table table-light table-bordered">
            <thead>
                <tr class="table table-primary">
                    <td>No</td>
                    <td>Kode Barang</td>
                    <td>Nama</td>
                    <td>harga</td>
                    <td>Stok</td>
                    <td>Spesifikasi</td>
                    <td>Gambar</td>
                    <td>Aksi</td>
                </tr>

                @php
                    $i = 1;
                @endphp

                @foreach ($barangs as $barang)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama }}</td>
                        <td>{{ $barang->harga }}</td>
                        <td>{{ $barang->stok }}</td>
                        <td>{{ $barang->spesifikasi }}</td>
                        <td>
                            <img src="{{ url('storage/' . $barang->gambar) }}" height="50px" alt="images">
                        </td>
                        <td>
                            <a class="btn btn-warning" href="{{ route('barang.edit', "$barang->id") }}">edit</a>
                            <a class="btn btn-danger" href="{{ route('barang.destroy', "$barang->id") }}" 
                               onclick="return confirm('Apakah Anda Yakin Menghapus Data Ini?')">delete</a>
                        </td>
                    </tr>
                @endforeach
            </thead>
        </table>
    </div>
</body>
</html>