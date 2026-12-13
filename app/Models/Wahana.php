<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wahana extends Model
{
    protected $fillable = [
        'judul',
        'tagline',
        'deskripsi',
        'foto',
        'tags',
    ];
}