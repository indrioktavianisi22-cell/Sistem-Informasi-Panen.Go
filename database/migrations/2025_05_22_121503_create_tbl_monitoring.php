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
        Schema::create('tbl_monitoring', function (Blueprint $table) {
           $table->bigIncrements('id_monitoring');
            $table->date('tanggal');
            $table->string('aktivitas');
            $table->string('jenis_tanaman');
            $table->string('lokasi_lahan');
            $table->string('luas_lahan');
            $table->float('suhu_udara'); 
            $table->float('kelembapan_tanah'); 
            $table->float('ph_tanah');
            $table->text('catatan')->nullable();
            $table->text('saran')->nullable();
            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_monitoring');
    }
};
