<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Evenement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::create([
            'nom' => 'Admin User',
            'email' => 'admin@evento.com',
            'mot_de_passe' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Regular User
        User::create([
            'nom' => 'salma tariq',
            'email' => 'salma@evento.com',
            'mot_de_passe' => Hash::make('tariq@salma'),
            'role' => 'user',
        ]);

        // Create some events
        $categories = ['Conférence', 'Atelier', 'Networking', 'Concert', 'Sport'];
        $locations = ['Rabat', 'Fes', 'Marakech', 'Temara', 'Casablanca'];

        for ($i = 1; $i <= 10; $i++) {
            Evenement::create([
                'titre' => 'Événement de test ' . $i,
                'description' => 'Ceci est une description pour l\'événement de test numéro ' . $i . '. Un moment inoubliable vous attend.',
                'categorie' => $categories[array_rand($categories)],
                'date_evenement' => Carbon::now()->addDays(rand(1, 30))->setHour(rand(9, 20))->setMinute(0),
                'lieu' => $locations[array_rand($locations)],
                'capacite_max' => rand(20, 100),
                'nb_inscrits' => 0,
                'statut' => 'ouvert',
                'createur_id' => 1,
            ]);
        }
    }
}
