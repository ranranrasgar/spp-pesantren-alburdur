<?php

namespace Database\Seeders;

use App\Models\Santri;
use App\Models\User;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create User Admin
        User::factory()->create([
            'email' => 'admin@ponpes.com',
            'password' => bcrypt('password'),
            'role' => 'Administrator',
        ]);
        // Pengurus
        User::factory()->create([
            'email' => 'pengurus@ponpes.com',
            'password' => bcrypt('password'),
            'role' => 'Pengurus',
        ]);

        // User Santry
        $user = User::factory(10)->create([
            'role' => 'Santri',
            'password' => bcrypt('password'),
        ]);

        $user->each(function ($user) {
            Santri::factory()->create([
                'user_id' => $user->id,
            ]);
        });


        // \App\Models\Santri::factory()->create();
        // \App\Models\User::factory()->create();
        // $this->call(SantrisTableSeeder::class);
        // $this->call(UsersTableSeeder::class);
        $this->call(CostsTableSeeder::class);
        \App\Models\InMail::factory()->create();
        \App\Models\OutMail::factory()->create();
    }
}
