<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penerbit extends Model
{
    use HasFactory;

    protected $table = 'penerbit';
    protected $guarded = [];

    public function buku()
    {
        return $this->hasOne(Buku::class, 'penerbit_id', 'id');
    }
}
