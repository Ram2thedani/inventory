<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $guarded = ['id'];

    public function Jenis()
    {
        return $this->belongsTo(Jenis::class, 'id_jenis', 'id');
    }

    public function Barang_masuk()
    {
        return $this->hasMany(Barang_masuk::class, 'id_barang', 'id');
    }

    public function Barang_keluar()
    {
        return $this->hasMany(Jenis::class, 'id_barang', 'id');
    }
}
