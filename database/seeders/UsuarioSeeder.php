<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@marketplace.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('12345678'),
                'rol' => 'administrador',
            ]
        );


        User::updateOrCreate(
            ['email' => 'artesano@marketplace.com'],
            [
                'name' => 'Artesano',
                'password' => Hash::make('12345678'),
                'rol' => 'artesano',
            ]
        );


        User::updateOrCreate(
            ['email' => 'comprador@marketplace.com'],
            [
                'name' => 'Comprador',
                'password' => Hash::make('12345678'),
                'rol' => 'comprador',
            ]
        );
    }
}