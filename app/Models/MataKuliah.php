<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{   protected $table = 'matakuliah';
    protected $primaryKey = 'Kode_mk'; 
    public $incrementing = false; 
    protected $keyType = 'string';
    public $timestamps = false;
    protected $fillable = ['Kode_mk','Nama_mk','sks','semester'];
    use HasFactory;

}
