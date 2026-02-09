<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang_keluar extends Model
{
    protected $guarded = ['id'];

    public function Barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }
}
