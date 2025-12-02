<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bungas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama');
            $table->string('nbi');
            $table->string('kelas');
            $table->string('praktikum');
            $table->string('sesi');
            //$table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('bungas');
    }
};
