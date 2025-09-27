<?php

namespace Modules\Configuration\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Configuration\Models\Configuration;

class GeneralConfigurationTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        Configuration::create([
            'trade_name' => 'Nombre Comercial',
            'reason_social' => 'Razón Social',
            'rfc' => 'RFC',
            'email' => 'email@example.com',
            'cellphone' => '0000000000',
            'website' => 'https://example.com',
            'street' => 'Calle',
            'exterior_number' => '1',
            'fiscal_regimen_id' => '1',
            'cologne_id' => '3',
            'location_id' => '1',
            'municipality_id' => '1',
            'state_country_id' => '1',
            'country_id' => '1',
            'postal_code_id' => '1',
            'iva_country' => 0.16
        ]);
    }
}
