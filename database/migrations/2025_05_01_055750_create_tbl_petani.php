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
        Schema::create('tbl_petani', function (Blueprint $table) {
            $table->bigIncrements('id_petani');
            $table->foreignId('user_id')->reference('id')->on('users')->onDelete('cascade');
            $table->string('kd_petani');
            $table->string('gender');
            $table->string('alamat');
            $table->string('no_hp');
            $table->string('kel_petani');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_petani');
    }
};
