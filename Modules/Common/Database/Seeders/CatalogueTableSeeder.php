<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\Catalogue;

class CatalogueTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $catalogues = [
            ['key_sat' => '78101802', 'description' => 'Servicios transporte de carga por carretera (en camión) a nivel regional y nacional', 'is_dangerous_material' => '0'],
            ['key_sat' => '78102205', 'description' => 'Servicios de entrega local de cartas o paquetes pequeños', 'is_dangerous_material' => '0'],
            ['key_sat' => '78101800', 'description' => 'Transporte de carga por carretera', 'is_dangerous_material' => '0'],

            ['key_sat' => '01010101', 'description' => 'No existe en el catálogo', 'is_dangerous_material' => '0,1']
        ];

        foreach ($catalogues as $catalogue) {
            Catalogue::create([
                'key_sat' => $catalogue['key_sat'],
                'description' => $catalogue['description'],
                'is_dangerous_material' => $catalogue['is_dangerous_material']
            ]);
        }
    }
}
