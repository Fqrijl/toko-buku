<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    //Defenisi Nama Table
    protected $table = 'quiz';

    //Definisikan Column yang di Proteksi
    protected $guarded = [];
    
}