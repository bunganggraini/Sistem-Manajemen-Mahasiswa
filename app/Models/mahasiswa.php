<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = "mahasiswas";
    public $timestamps = true;

    protected $fillable = [
        'nbi',
        'nama',
        'id_mk',
        'id_prak',
        'foto'
    ];

    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class, 'id_mk');
    }

    public function bunga()
    {
        return $this->belongsTo(Bunga::class, 'id_prak');
    }
}
