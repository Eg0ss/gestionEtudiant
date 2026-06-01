<?php

namespace Database\Seeders;

use App\Models\Cours;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(50)->create();

        //4 filieres
        $filiere = Filiere::factory()->count(4)->create();

        //4 cours par filiere
        $filiere->each(function ($filiere){
        Cours::factory()->count(4)->create(['filiere_id' => $filiere->id]);
        });

        //50 etudiants
        User::factory()->count(50)->create(['filiere_id' => function() use ($filiere){
            return $filiere->random()->id;
        }]);
    }
}

