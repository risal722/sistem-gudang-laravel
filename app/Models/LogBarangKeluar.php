<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogBarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'log_barang_keluar'; // pastikan sama dengan migration
    protected $fillable = ['barang_id', 'jumlah'];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
