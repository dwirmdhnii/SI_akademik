<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{   
    protected $table = 'jadwal_akademik';
    protected $primaryKey = 'Kode_mk';
     public $incrementing = false; 
    use HasFactory;

    protected $fillable = ['id','hari','Kode_mk','id_ruang','id_Gol'];
    
     public $timestamps = false;
     public function matakuliah()
     {
         return $this->belongsTo(Matakuliah::class, 'Kode_mk', 'Kode_mk');
     }
     
public function ruang()
{
    return $this->belongsTo(ruang::class, 'id_ruang');
}

public function golongan()
{
    return $this->belongsTo(golongan::class, 'id_Gol');
}

}
