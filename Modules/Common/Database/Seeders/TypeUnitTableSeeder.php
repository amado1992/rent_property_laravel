<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\TypeUnit;

class TypeUnitTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $units = [
            [
                'name' => 'Apartamento Estándar',
                'description' => 'Unidad residencial básica con 1-3 habitaciones en edificio multifamiliar.'
            ],
            [
                'name' => 'Penthouse',
                'description' => 'Unidad de lujo en el último piso con amenities exclusivos.'
            ],
            [
                'name' => 'Estudio',
                'description' => 'Espacio único que combina sala, dormitorio y cocina en un área reducida.'
            ],
            [
                'name' => 'Dúplex',
                'description' => 'Unidad distribuida en dos niveles conectados internamente.'
            ],
            [
                'name' => 'Local Comercial',
                'description' => 'Espacio diseñado para actividades comerciales o de negocio.'
            ],
            [
                'name' => 'Oficina Privada',
                'description' => 'Espacio profesional independiente dentro de un edificio corporativo.'
            ],
            [
                'name' => 'Bodega',
                'description' => 'Área de almacenamiento con acceso para carga/descarga.'
            ],
            [
                'name' => 'Cochera',
                'description' => 'Espacio asignado para estacionamiento vehicular.'
            ],
            [
                'name' => 'Área Común',
                'description' => 'Espacios compartidos como salones sociales, gimnasios o piscinas.'
            ],
            [
                'name' => 'Suite Ejecutiva',
                'description' => 'Unidad premium con acabados de alta gama y servicios incluidos.'
            ]
        ];

        foreach ($units as $unit) {
            TypeUnit::create($unit);
        }

        Model::reguard();
    }
}
