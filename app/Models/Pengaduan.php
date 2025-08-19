<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'tbl_pengaduan';
    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
    'tgl_pengaduan',
    'nm_pengirim',
    'isi_pengaduan',
    'lokasi_lahan',
    'foto_pendukung',
    'status_tanggapan',
];

    public function lahan()
    {
        return $this->belongsTo(Lahan::class, 'lokasi_lahan');
    }
}
