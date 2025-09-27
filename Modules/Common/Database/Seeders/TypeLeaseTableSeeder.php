<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\TypeLease;

class TypeLeaseTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $types = [
            [
                'name' => 'Residencial',
                'description' => 'Contratos para vivienda familiar o personal'
            ],
            [
                'name' => 'Comercial',
                'description' => 'Arrendamientos para negocios, oficinas o locales'
            ],
            [
                'name' => 'Vacacional',
                'description' => 'Alquileres temporales por días o semanas'
            ],
            [
                'name' => 'Industrial',
                'description' => 'Para bodegas, naves industriales o espacios de manufactura'
            ],
            [
                'name' => 'Agrícola',
                'description' => 'Arrendamiento de tierras para cultivo o ganadería'
            ],
            [
                'name' => 'Mixto',
                'description' => 'Combinación de usos (ej: local comercial en planta baja con vivienda arriba)'
            ],
            [
                'name' => 'Institucional',
                'description' => 'Para gobiernos, ONGs o entidades educativas'
            ]
        ];

        foreach ($types as $type) {
            TypeLease::firstOrCreate(
                ['name' => $type['name']],
                $type
            );
        }

        Model::reguard();
    }
}
