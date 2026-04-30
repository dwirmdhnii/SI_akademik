<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pengampu extends Model
{
    protected $table = 'pengampu';
    protected $fillable = ['NIP','Kode_mk'];
    
    use HasFactory;
}
