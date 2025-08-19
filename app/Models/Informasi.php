<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Informasi extends Model
{
    use HasFactory;

    protected $table = 'tbl_informasi';
    protected $primaryKey = 'id';

    protected $fillable = [
        'judul', 
        'deskripsi',
        'link_video'
    ];

}
