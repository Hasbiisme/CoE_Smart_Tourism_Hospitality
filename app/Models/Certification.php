<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $table = 'certification';

    protected $fillable = [
        'judul',
        'foto',
        'deskripsi'
    ];
}
