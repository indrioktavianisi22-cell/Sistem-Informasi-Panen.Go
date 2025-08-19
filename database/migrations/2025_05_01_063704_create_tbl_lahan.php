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
        Schema::create('tbl_lahan', function (Blueprint $table) {
            $table->bigIncrements('id_lahan');
            $table->string('kd_lahan');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('luas_lahan');
            $table->string('lokasi_lahan');
            $table->string('status_kepemilikan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_lahan');
    }
};
