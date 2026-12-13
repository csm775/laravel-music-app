<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Comptes de démonstration (mot de passe : « password ») et morceaux.
     */
    public function run(): void
    {
        if (User::where('email', 'admin@sahelsound.test')->doesntExist()) {
            User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@sahelsound.test',
                'admin' => true,
            ]);
        }

        if (User::where('email', 'user@sahelsound.test')->doesntExist()) {
            User::factory()->create([
                'name' => 'Auditeur',
                'email' => 'user@sahelsound.test',
            ]);
        }

        $this->call(TrackSeeder::class);
    }
}
