<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'libelle',
        'note',
        'date',
        'etudiant_id',
        'matiere_id'
    ];
}
