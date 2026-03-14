<?php

namespace Database\Seeders;

use App\Models\Membre;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MembreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('fr_FR');
        $membreUsers = User::where('role', 'membre')->get();
        $agents = User::where('role', 'agent')->get();

        foreach ($membreUsers as $user) {
            Membre::create([
                'user_id' => $user->id,
                'agent_id' => $agents->random()->id,
                // numero_membre est auto-généré dans le boot() du modèle
                'nom' => $faker->lastName,
                'prenom' => $faker->firstName,
                'telephone' => '+2217' . $faker->numberBetween(0, 8) . $faker->numerify('#######'),
                'genre' => $faker->randomElement(['M', 'F']),
                'adresse' => $faker->address,
                'statut' => 'actif',
                'piece_identite' => 'ID-' . $faker->numerify('#########'),
                'date_naissance' => $faker->date('Y-m-d', '-18 years'),
            ]);
        }
    }
}
