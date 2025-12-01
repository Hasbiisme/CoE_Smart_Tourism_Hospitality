<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopTraining extends Model
{
    protected $table = 'workshop_training';

    protected $fillable = [
        'judul',
        'foto',
        'deskripsi'
    ];
}
