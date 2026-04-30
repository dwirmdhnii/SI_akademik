<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KRS extends Model
{
    protected $primaryKey = 'NIM';
    protected $table = 'krs';

    public $incrementing = false; 
    public $timestamps = false;
    protected $fillable = ['NIM','Kode_mk'];
    
    use HasFactory;

    public function Mahasiswa()
{
    return $this->belongsTo(mahasiswa::class, 'NIM');
}
public function MataKuliah()
{
    return $this->belongsTo(matakuliah::class, 'Kode_mk');
}
}
