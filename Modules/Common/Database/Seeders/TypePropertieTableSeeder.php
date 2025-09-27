<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\TypePropertie;

class TypePropertieTableSeeder extends Seeder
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
                'name' => 'Casa',
                'description' => 'Vivienda unifamiliar independiente con terreno propio.'
            ],
            [
                'name' => 'Apartamento',
                'description' => 'Unidad residencial dentro de un edificio multifamiliar.'
            ],
            [
                'name' => 'Townhouse',
                'description' => 'Vivienda adosada que comparte paredes laterales con otras unidades.'
            ],
            [
                'name' => 'Penthouse',
                'description' => 'Apartamento de lujo ubicado en el último piso de un edificio.'
            ],
            [
                'name' => 'Local Comercial',
                'description' => 'Espacio diseñado para actividades comerciales o de negocio.'
            ],
            [
                'name' => 'Oficina',
                'description' => 'Espacio destinado a actividades profesionales o corporativas.'
            ],
            [
                'name' => 'Bodega',
                'description' => 'Área de almacenamiento o logística.'
            ],
            [
                'name' => 'Terreno',
                'description' => 'Lote vacío disponible para construcción o inversión.'
            ],
            [
                'name' => 'Casa Vacacional',
                'description' => 'Propiedad destinada a alquileres temporales/turísticos.'
            ],
            [
                'name' => 'Edificio Residencial',
                'description' => 'Conjunto completo de apartamentos bajo una misma propiedad.'
            ]
        ];

        foreach ($types as $type) {
            TypePropertie::firstOrCreate(
                ['name' => $type['name']],
                $type
            );
        }

        Model::reguard();
    }
}
