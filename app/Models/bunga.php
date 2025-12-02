<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bunga extends Model
{
    use HasFactory;
    protected $table="bungas";
    public $timestamps=false;

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'id_prak');
    }
}