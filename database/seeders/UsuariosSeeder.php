<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuariosSeeder extends Seeder
{
    public function run()
    {
        DB::table('usuarios')->insert([
            [
                'nombre' => 'Admon',
                'email' => 'admon@robotics.com',
                'password' => Hash::make('Adm@2022'),
                'rol' => 'Administrative',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Tecmilenio',
                'email' => 'tecmilenio@robotics.com',
                'password' => Hash::make('Adm@2022'),
                'rol' => 'Teacher',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nombre' => 'Student',
                'email' => 'student@robotics.com',
                'password' => Hash::make('Adm@2022'),
                'rol' => 'Student',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
