<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('tbl_pengaduan', function (Blueprint $table) {
            $table->bigIncrements('id_pengaduan');
            $table->date('tgl_pengaduan');
            $table->string('nm_pengirim');
            $table->string('lokasi_lahan');
            $table->string('status_tanggapan')->default('Diproses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
