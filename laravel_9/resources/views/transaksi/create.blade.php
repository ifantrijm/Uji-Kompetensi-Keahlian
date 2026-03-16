<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary">
        <a class="nav-link text-light ms-5" href="/barang">Barang</a>
        <a class="nav-link text-light ms-5" href="/transaksi">Transaksi</a>
        <a class="nav-link text-light ms-5 ms-auto mx-5" href="{{ route('logout') }}">Logout {{ session('key.0.nama') }}</a>
    </nav>

    <div class="container alert alert-info mt-5">
        <h1 class="text-center">Tambah Transaksi</h1>
        <form action="{{ route('transaksi.store') }}" method="post">
            @csrf
            <input class="form-control mb-3" type="text" name="kode_transaksi" value="{{ time() }}">
            <select class="form-control mb-3" name="barang_id" id="" required>
                <option value="">Pilih Barang</option>
                @foreach ($barangs as $barang)
                    <option value="{{ $barang->id }}"> {{ $barang->nama }} -- Rp. {{ $barang->harga }} </option>
                @endforeach
            </select>
            <input class="form-control mb-3" type="text" name="petugas" value="{{ $petugas->nama }}" disabled>
            <input class="form-control mb-3" type="hidden" name="petugas_id" value="{{ $petugas->id }}">
            <input class="form-control mb-3" type="number" name="jumlah" placeholder="Jumlah" required>
            <input class="form-control mb-3" type="number" name="total_bayar" placeholder="Total Bayar" required>
            <input class="form-control mb-3" type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">
            <button class="form-control btn btn-primary" type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>         