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
        Schema::create('tbl_hasil_panen', function (Blueprint $table) {
            $table->bigIncrements('id_hasilpanen');
            $table->string('kd_lahan');
            $table->string('jenis_komoditas');
            $table->string('jumlah');
            $table->string('satuan');
            $table->date('tgl_penanaman');
            $table->date('tgl_panen');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_hasil_panen');
    }
};
