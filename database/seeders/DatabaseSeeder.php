<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $personal = User::create([
            'name' => 'Personal Teste',
            'email' => 'personal@teste.com',
            'password' => Hash::make('123456'),
            'role' => 'personal',
        ]);

        User::create([
            'name' => 'Aluno Teste',
            'email' => 'aluno@teste.com',
            'password' => Hash::make('123456'),
            'role' => 'aluno',
            'personal_id' => $personal->id,
        ]);

        $this->call([
            ExercicioSeeder::class,
        ]);
    }
}
