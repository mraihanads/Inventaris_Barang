<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiBarang extends Model
{
    use HasFactory;

    protected $table = 'lokasi_barang';
    protected $fillable = ['nama', 'deskripsi'];

    // 1 lokasi punya banyak barang
    public function barang()
    {
        return $this->hasMany(Barang::class, 'lokasi_barang_id');
    }

    // 1 lokasi punya banyak user (staf)
    public function users()
    {
        return $this->hasMany(User::class, 'lokasi_barang_id');
    }
}
