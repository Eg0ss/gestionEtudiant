<?php

namespace Database\Factories;

use App\Models\Cours;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cours>
 */
class CoursFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->randomElement([

            'Algorithmique et Structure de Données',

            'Programmation Orientée Objet PHP',

            'Développement Mobile Android',

            'Architecture des Réseaux',

            'Sécurité Informatique',

            'Administration de Bases de Données',

            'Cloud Computing et DevOps',

            'Intelligence Artificielle et Machine Learning',

            'Analyse et Conception (UML)',

            'Gestion de Projets Informatiques',

            'Marketing Digital et Réseaux Sociaux',

            'Comptabilité Générale',

            'Droit du Travail',

            'Économie Monétaire',

            'Statistiques Appliquées',

            'Anglais des Affaires',

            'Communication Interpersonnelle',

            'E-commerce et Stratégie Web',

            'Systèmes d\'Exploitation (Linux)',

            'Programmation Frontend (React/Vue)',

            'Audit et Contrôle de Gestion',

            'Management des Organisations',

            'Finance de Marché',

            'Relations Internationales',

            'Droit Constitutionnel',

            'Fiscalité des Entreprises',

            'Logistique et Supply Chain',

            'Big Data et Data Visualisation',

            'Cybersécurité Avancée',

            'Développement Backend avec Laravel'

        ]),
 
        ];
    }
}
