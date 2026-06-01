<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Filiere extends Model
{
   use HasFactory;
   protected $fillable = ['nom'];

   //Un filiere pour plusieurs etudiants
   public function etudiants(){
       return $this->hasMany(Etudiant::class);
   }
   //Un filiere pour plusieurs cours
   public function cours(){
       return $this->hasMany(Cours::class);
   }
}
