<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $artesano = User::firstOrCreate(
            ['email' => 'artesano@marketplace.com'],
            [
                'name' => 'Artesano',
                'password' => Hash::make('12345678'),
                'rol' => 'artesano'
            ]
        );

        $productos = [
            [
                'nombre' => 'Cerámica decorativa',
                'categoria' => 'Cerámica',
                'precio' => 45.00,
                'descripcion' => 'Cerámica artesanal elaborada a mano',
                'estado' => 'Disponible'
            ],
            [
                'nombre' => 'Tejido artesanal',
                'categoria' => 'Textiles',
                'precio' => 60.00,
                'descripcion' => 'Tejido tradicional elaborado por artesanos locales',
                'estado' => 'Disponible'
            ],
            [
                'nombre' => 'Canasta tradicional',
                'categoria' => 'Fibra natural',
                'precio' => 35.00,
                'descripcion' => 'Canasta elaborada con fibras naturales',
                'estado' => 'Disponible'
            ]
        ];

        foreach ($productos as $producto) {
            Producto::firstOrCreate(
                [
                    'user_id' => $artesano->id,
                    'nombre' => $producto['nombre']
                ],
                $producto
            );
        }
    }
}