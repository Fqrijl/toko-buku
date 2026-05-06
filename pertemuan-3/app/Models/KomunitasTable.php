<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomunitasTable extends Model
{
    protected $table = 'komunitas';

    public function users()
    {
        return $this->belongsToMany(User::class, 'komunitas_user', 'komunitas_id', 'user_id');
    }
}
