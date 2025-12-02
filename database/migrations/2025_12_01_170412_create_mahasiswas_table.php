<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nbi');
            $table->string('nama');
            $table->unsignedBigInteger('id_mk');
            $table->unsignedBigInteger('id_prak');
            $table->string('foto')->nullable();
            $table->timestamps();

            // foreign key
            $table->foreign('id_mk')->references('id')->on('matakuliahs')->onDelete('cascade');
            $table->foreign('id_prak')->references('id')->on('bungas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
