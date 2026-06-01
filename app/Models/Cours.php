<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cours extends Model
{
    use HasFactory;
    protected $fillable = ['nom', 'description', 'filiere_id'];

    //un cours pour plusieurs etudiants
    public function etudiants(){
        return $this->belongsToMany(Etudiant::class);
    }
    
    //1 cours pour une filliere
    public function filiere(){
        return $this->belongsTo(Filiere::class);
    }
}
