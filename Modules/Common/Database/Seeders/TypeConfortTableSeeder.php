<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\TypeConfort;

class TypeConfortTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $comforts = [
            [
                'name' => 'Piscina',
                'description' => 'Área de piscina para uso de los residentes'
            ],
            [
                'name' => 'Gimnasio',
                'description' => 'Sala de ejercicios equipada'
            ],
            [
                'name' => 'Parqueadero',
                'description' => 'Espacio designado para estacionamiento vehicular'
            ],
            [
                'name' => 'Área BBQ',
                'description' => 'Zona con parrillas para asados'
            ],
            [
                'name' => 'Salón Social',
                'description' => 'Espacio para eventos y reuniones'
            ],
            [
                'name' => 'Jardines',
                'description' => 'Áreas verdes y jardines comunes'
            ],
            [
                'name' => 'Seguridad 24/7',
                'description' => 'Vigilancia permanente con guardias y cámaras'
            ],
            [
                'name' => 'Sala de Cine',
                'description' => 'Sala privada de proyección'
            ],
            [
                'name' => 'Spa',
                'description' => 'Área con sauna y jacuzzi'
            ],
            [
                'name' => 'Cancha Deportiva',
                'description' => 'Cancha multifuncional (tenis, fútbol, básquet)'
            ],
            [
                'name' => 'Lavandería',
                'description' => 'Área con lavadoras y secadoras comunitarias'
            ],
            [
                'name' => 'Ascensor',
                'description' => 'Servicio de elevador en el edificio'
            ],
            [
                'name' => 'Concierge',
                'description' => 'Servicio de recepción y asistencia'
            ],
            [
                'name' => 'Terraza',
                'description' => 'Área exterior con vista panorámica'
            ],
            [
                'name' => 'Guardería',
                'description' => 'Espacio para cuidado de niños'
            ],
            [
                'name' => 'Pet Friendly',
                'description' => 'Ambiente apto para mascotas'
            ],
            [
                'name' => 'Bicicletero',
                'description' => 'Espacio seguro para guardar bicicletas'
            ]
        ];

        foreach ($comforts as $comfort) {
            TypeConfort::firstOrCreate(
                ['name' => $comfort['name']],
                $comfort
            );
        }

        Model::reguard();
    }
}
