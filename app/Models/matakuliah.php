<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class matakuliah extends Model
{
    use HasFactory;
    protected $table="matakuliahs";
    public $timestamps=true;

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'id_mk');
    }
}