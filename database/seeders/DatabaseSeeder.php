<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //  User::factory(100)->create();

        User::factory()->create([
          
            'nom' => 'Essaidi',
            'prenom'=>'Aicha',
            'datenaissance'=>'2005-04-17',
            'role'=>'admin',
            'email' => 'aichaessaidi20@gmail.com',
            'password'=>Hash::make('aicha@admin2025'),
        ]);
    }
}
