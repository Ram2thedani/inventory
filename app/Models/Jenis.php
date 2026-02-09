<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenis extends Model
{
    protected $guarded = ['id'];

    public function Barang()
    {
        return $this->hasMany(Barang::class, 'id_jenis', 'id');
    }
}
