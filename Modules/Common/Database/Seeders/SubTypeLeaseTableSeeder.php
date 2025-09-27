<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\SubTypeLease;

class SubTypeLeaseTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // Initial cleanup (optional in development)
        SubTypeLease::truncate();
        $subtypes = [
            [
                'name' => 'Residencial Fijo',
                'description' => 'Contrato estándar para vivienda con plazo definido (ej: 1-2 años)',
                'type_lease_id' => null
            ],
            [
                'name' => 'Comercial Triple Net',
                'description' => 'Arrendatario paga renta + impuestos + seguros + mantenimiento',
                'type_lease_id' => null
            ],
            [
                'name' => 'Vacacional Corto Plazo',
                'description' => 'Alquiler por días/semanas (ej: Airbnb) con tarifas dinámicas',
                'type_lease_id' => null
            ],
            [
                'name' => 'Alquiler de compra',
                'description' => 'Parte del pago se aplica como enganche para futura compra',
                'type_lease_id' => null
            ],
            [
                'name' => 'Subarriendo',
                'description' => 'Arrendatario principal subalquila a terceros con autorización',
                'type_lease_id' => null
            ],
            [
                'name' => 'Mes a Mes',
                'description' => 'Contrato flexible renovable mensualmente sin penalización',
                'type_lease_id' => null
            ],
            [
                'name' => 'Corporativo',
                'description' => 'Para empleados de empresas con cláusulas especiales',
                'type_lease_id' => null
            ],
            [
                'name' => 'Temporal Estudiantil',
                'description' => 'Duración acorde a ciclos académicos (ej: 6-9 meses)',
                'type_lease_id' => null
            ],
            [
                'name' => 'Propietario cubre impuestos y mantenimiento',
                'description' => 'Propietario cubre impuestos y mantenimiento',
                'type_lease_id' => null
            ],
            [
                'name' => 'Alquiler con Opción a Servicios',
                'description' => 'Incluye servicios como limpieza, lavandería, etc.',
                'type_lease_id' => null
            ]
        ];

        foreach ($subtypes as $subtype) {
            SubTypeLease::firstOrCreate(
                ['name' => $subtype['name']],
                $subtype
            );
        }

        Model::reguard();

    }
}
