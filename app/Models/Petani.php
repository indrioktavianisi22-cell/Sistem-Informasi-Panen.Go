<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    use HasFactory;

    public $table = "tbl_petani";

    protected $fillable = [
       'kd_petani', 'foto_petani', 'user_id', 'gender', 'alamat', 'no_hp', 'kel_petani'
    ];

    protected $primaryKey = 'id_petani';

    public function user(){
        return $this->belongsTo(User::class,'user_id','id');
    }
}
