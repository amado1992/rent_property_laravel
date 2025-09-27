<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\PaymentTypeCategory;

class PaymentTypeCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $categories = [
            [
                'name' => 'Modalidad/Frecuencia',
                'description' => 'Categoriza pagos según la periodicidad del pago'
            ],
            [
                'name' => 'Método/Forma de Pago',
                'description' => 'Clasifica los medios de pago aceptados'
            ],
            [
                'name' => 'Instrumento Financiero',
                'description' => 'Tipos de instrumentos bancarios o financieros'
            ],
            [
                'name' => 'Medios Digitales',
                'description' => 'Plataformas de pago electrónicas'
            ],
            [
                'name' => 'Especiales/Condicionados',
                'description' => 'Pagos con características particulares'
            ]
        ];

        foreach ($categories as $category) {
            PaymentTypeCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        Model::reguard();
    }
}
