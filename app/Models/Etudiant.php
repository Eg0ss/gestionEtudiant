<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Etudiant extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'prenom', 'email', 'telephone','date_naissance', 'genre', 'filiere_id'];

    //Un etudiant pour une filière
    public function filiere(){
        return $this->belongsTo(Filiere::class);
    }
    //un etudiant pour plusieurs cours
    public function cours(){
        return $this->belongsToMany(Cours::class);
    }

}
