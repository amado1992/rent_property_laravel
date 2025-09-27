<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\StateCountry;

class StateCountryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $states_countries = [
            ['code' => 'AGU', 'name' => 'Aguascalientes'],
            ['code' => 'BCN', 'name' => 'Baja California'],
            ['code' => 'BCS', 'name' => 'Baja California Sur'],
            ['code' => 'CAM', 'name' => 'Campeche'],
            ['code' => 'CHP', 'name' => 'Chiapas'],
            ['code' => 'CHH', 'name' => 'Chihuahua'],
            ['code' => 'COA', 'name' => 'Coahuila'],
            ['code' => 'COL', 'name' => 'Colima'],
            ['code' => 'CMX', 'name' => 'Ciudad de México'],
            ['code' => 'DUR', 'name' => 'Durango'],
            ['code' => 'GUA', 'name' => 'Guanajuato'],
            ['code' => 'GRO', 'name' => 'Guerrero'],
            ['code' => 'HID', 'name' => 'Hidalgo'],
            ['code' => 'JAL', 'name' => 'Jalisco'],
            ['code' => 'MEX', 'name' => 'Estado de México'],
            ['code' => 'MIC', 'name' => 'Michoacán'],
            ['code' => 'MOR', 'name' => 'Morelos'],
            ['code' => 'NAY', 'name' => 'Nayarit'],
            ['code' => 'NLE', 'name' => 'Nuevo León'],
            ['code' => 'OAX', 'name' => 'Oaxaca'],
            ['code' => 'PUE', 'name' => 'Puebla'],
            ['code' => 'QUE', 'name' => 'Querétaro'],
            ['code' => 'ROO', 'name' => 'Quintana Roo'],
            ['code' => 'SLP', 'name' => 'San Luis Potosí'],
            ['code' => 'SIN', 'name' => 'Sinaloa'],
            ['code' => 'SON', 'name' => 'Sonora'],
            ['code' => 'TAB', 'name' => 'Tabasco'],
            ['code' => 'TAM', 'name' => 'Tamaulipas'],
            ['code' => 'TLA', 'name' => 'Tlaxcala'],
            ['code' => 'VER', 'name' => 'Veracruz'],
            ['code' => 'YUC', 'name' => 'Yucatán'],
            ['code' => 'ZAC', 'name' => 'Zacatecas']
        ];

        foreach ($states_countries as $state) {
            StateCountry::create([
                'code' => $state['code'],
                'name' => $state['name'],
                'country_id' => 1,
            ]);
        }
    }
}
