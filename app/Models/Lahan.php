<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lahan extends Model
{
    use HasFactory;

    protected $table = 'tbl_lahan';
    protected $primaryKey = 'id_lahan';

    protected $fillable = [
        'kd_lahan',
        'user_id', 
        'luas_lahan',
        'lokasi_lahan',
        'status_kepemilikan',
        'foto_lahan',
    ];

    // Relasi ke model Petani
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function harvests()
    {
        return $this->hasMany(Hasilpanen::class, 'kd_lahan', 'kd_lahan');
    }
}
