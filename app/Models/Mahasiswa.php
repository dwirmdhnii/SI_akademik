<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas'; 
    protected $primaryKey = 'NIM'; 
    public $incrementing = false; 
    protected $keyType = 'string';

    use HasFactory;
    protected $fillable = ['NIM', 'Nama', 'Alamat', 'Nohp', 'Semester', 'id_Gol'];
    public $timestamps = false;

    // Di model Mahasiswa
public function golongan()
{
    return $this->belongsTo(golongan::class, 'id_Gol');
}

}
