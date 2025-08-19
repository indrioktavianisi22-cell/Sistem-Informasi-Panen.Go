<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Monitoring extends Model
{
    use HasFactory;

    protected $table = 'tbl_monitoring';
    protected $primaryKey = 'id_monitoring';

    protected $fillable = [
    'tanggal',
    'aktivitas',
    'jenis_tanaman',
    'lokasi_lahan',
    'luas_lahan',
    'suhu_udara',
    'kelembapan_tanah',
    'ph_tanah',
    'catatan',
    'saran'
];

    public function lahan()
    {
        return $this->belongsTo(Lahan::class, 'lokasi_lahan');
    }

}
