<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class golongan extends Model
{
    protected $primaryKey = 'id_Gol';

    protected $table = 'golongan'; 
    protected $fillable = ['id_Gol', 'nama_Gol'];
    use HasFactory;
}
