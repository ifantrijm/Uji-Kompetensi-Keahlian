<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_transaksi', 'barang_id', 'petugas_id', 'tanggal', 'jumlah', 'total_bayar'
    ];

    public function petugas()
    {
        return $this->belongsTo(Petugas::class);
    }
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

}
