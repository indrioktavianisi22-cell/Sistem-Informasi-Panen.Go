<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hasilpanen extends Model
{
    use HasFactory;

    protected $table = 'tbl_hasil_panen';
    protected $primaryKey = 'id_hasilpanen';

    protected $fillable = [
        'id_hasilpanen',
        'kd_lahan', 
        'jenis_komoditas',
        'jumlah',
        'satuan',
        'tgl_penanaman',
        'tgl_panen',
        'foto_hasilpanen',
    ];

    // Relasi ke model Lahan
    public function lahan()
    {
        return $this->belongsTo(Lahan::class, 'kd_lahan');
    }
}
