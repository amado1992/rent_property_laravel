<?php

namespace Modules\Inventory\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Inventory\Models\MotiveMovement;

class MotiveMovementTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $motive_movements = [
            [
                'name' => 'Salida',
                'operation' => 'SUBTRACTION',
                'system' => true,
                'description' => 'Operación para darle salida a un producto en un inventario.'
            ],
            [
                'name' => 'Entrada',
                'operation' => 'SUM',
                'system' => true,
                'description' => 'Operación para darle entrada a un producto en un inventario.'
            ],
            [
                'name' => 'Ajuste',
                'operation' => 'ADJUSTMENT',
                'system' => true,
                'description' => 'Operación para ajustar la existencia real del producto en un inventario.'
            ]
        ];

        foreach ($motive_movements as $motive_movement) {
            MotiveMovement::create([
                'name' => $motive_movement['name'],
                'operation' => $motive_movement['operation'],
                'system' => $motive_movement['system'],
                'description' => $motive_movement['description']
            ]);
        }
    }
}
