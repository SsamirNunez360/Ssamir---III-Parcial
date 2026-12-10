<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioApiSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'admin@examen.test')->first() ?? new User();
        $user->name = 'Administrador';
        $user->email = 'admin@examen.test';
        $user->username = 'admin';
        $user->password = Hash::make('12345678');
        $user->save();
    }
}