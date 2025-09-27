<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\UnitMeasurement;

class UnitMeasurementTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $unit_measurements = [
            ['key_sat' => 'E48', 'description' => 'Unidad de Servicio'],
            ['key_sat' => 'H87', 'description' => 'Pieza'],
            ['key_sat' => 'XRO', 'description' => 'Rollo'],
            ['key_sat' => 'LTR', 'description' => 'Litro'],
            ['key_sat' => 'GRM', 'description' => 'Gramo'],
            ['key_sat' => 'CMT', 'description' => 'Centímetro'],
            ['key_sat' => 'KGM', 'description' => 'Kilogramo'],
            ['key_sat' => 'KT', 'description' => 'KIT'],
            ['key_sat' => 'D63', 'description' => 'Libro'],
            ['key_sat' => 'LEF', 'description' => 'Hoja'],
            ['key_sat' => 'XBX', 'description' => 'Caja'],
            ['key_sat' => 'X4G', 'description' => 'Caja de cartón']
        ];

        foreach ($unit_measurements as $unt_measurement) {
            UnitMeasurement::create([
                'key_sat' => $unt_measurement['key_sat'],
                'description' => $unt_measurement['description']
            ]);
        }
    }
}
