<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ruang extends Model
{
    protected $table = 'ruang'; 
    protected $primaryKey = 'id_ruang';

    protected $fillable = ['id_ruang','nama_ruang'];
    use HasFactory;
}
