<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Transaksi Barang</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary">
        <a class="nav-link text-light ms-5" href="/barang">Barang</a>
        <a class="nav-link text-light ms-5" href="/transaksi">Transaksi</a>
        <a class="nav-link active text-light ms-5 ms-auto mx-5" href="{{ route('logout') }}">Logout {{ session('key.0.nama') }}</a>
    </nav>

    <div class="container alert alert-info mt-5">
        <h1 class="text-center">Transaksi Barang</h1>
        <a class="col-md-3 btn btn-primary mb-3" href="{{ url('/transaksi/create') }}">Tambah Transaksi</a>
        <table class="table table-light table-bordered">
            <thead>
                <tr class="table table-primary">
                    <td>No</td>
                    <td>Tanggal</td>
                    <td>Kode Transaksi</td>
                    <td>Petugas</td>
                    <td>Barang</td>
                    <td>Harga</td>
                    <td>Qty</td>
                    <td>Total Bayar</td>
                    <td>Kembalian</td>
                    <td>Aksi</td>
                </tr>

                @php
                    $i = 1;
                @endphp

                @foreach ($transaksis as $transaksi)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $transaksi->tanggal }}</td>
                        <td>{{ $transaksi->kode_transaksi }}</td>
                        <td>{{ $transaksi->petugas->nama }}</td>
                        <td>{{ $transaksi->barang->nama }}</td>
                        <td>Rp.{{number_format ($transaksi->barang->harga,0,',','.')}}</td>
                        <td>{{ $transaksi->jumlah }}</td>
                        <td>Rp.{{number_format ($transaksi->total_bayar,0,',','.')}}</td>
                        <td>Rp.{{number_format ($transaksi->total_bayar - $transaksi->jumlah * $transaksi->barang->harga,0,',','.')  }}</td>
                        <td>
                            <a href="{{ route('transaksi.destroy', $transaksi->id) }}" class="btn btn-danger" onclick="return confirm('Apakah Anda Yakin Menghapus Data Ini?')">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </thead>
        </table>
    </div>
</body>
</html>
