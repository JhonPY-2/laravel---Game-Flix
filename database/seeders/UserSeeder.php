<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
   

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

          

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('13124124'),
        ])->assignRole('usuario');

        User::factory(9)->create();
    }
    }