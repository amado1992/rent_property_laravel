<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\TypeService;

class TypeServiceTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $services = [
            [
                'name' => 'Agua',
                'description' => 'Suministro de agua potable para la unidad'
            ],
            [
                'name' => 'Luz',
                'description' => 'Servicio de energía eléctrica'
            ],
            [
                'name' => 'Gas',
                'description' => 'Suministro de gas natural o envasado'
            ],
            [
                'name' => 'Internet',
                'description' => 'Conexión a internet de alta velocidad'
            ],
            [
                'name' => 'Limpieza',
                'description' => 'Servicio de limpieza de áreas comunes'
            ],
            [
                'name' => 'Seguridad',
                'description' => 'Vigilancia 24/7 con personal de seguridad'
            ],
            [
                'name' => 'Mantenimiento',
                'description' => 'Reparaciones y mantenimiento preventivo'
            ],
            [
                'name' => 'Ascensor',
                'description' => 'Mantenimiento y operación de ascensores'
            ],
            [
                'name' => 'Piscina',
                'description' => 'Mantenimiento y limpieza de piscina'
            ],
            [
                'name' => 'Jardinería',
                'description' => 'Cuidado de áreas verdes y jardines'
            ],
            [
                'name' => 'TV Cable',
                'description' => 'Servicio de televisión por cable'
            ],
            [
                'name' => 'Aire Acondicionado',
                'description' => 'Mantenimiento de sistemas de climatización'
            ],
            [
                'name' => 'Parqueadero',
                'description' => 'Servicio de estacionamiento vigilado'
            ],
            [
                'name' => 'Gimnasio',
                'description' => 'Mantenimiento de equipos y área deportiva'
            ],
            [
                'name' => 'Administración',
                'description' => 'Honorarios de administración del condominio'
            ]
        ];

        foreach ($services as $service) {
            TypeService::firstOrCreate(
                ['name' => $service['name']],
                $service
            );
        }

        Model::reguard();
    }
}
