<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\FiscalRegimen;

class FiscalRegimenTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $fiscalRegimens = [
            ['key_sat' => '601', 'description' => 'General de Ley Personas Morales'],
            ['key_sat' => '603', 'description' => 'Personas Morales con Fines no Lucrativos'],
            ['key_sat' => '605', 'description' => 'Sueldos y Salarios e Ingresos Asimilados a Salarios'],
            ['key_sat' => '606', 'description' => 'Arrendamiento'],
            ['key_sat' => '607', 'description' => 'Régimen de Enajenación o Adquisición de Bienes'],
            ['key_sat' => '608', 'description' => 'Demás ingresos'],
            ['key_sat' => '610', 'description' => 'Residentes en el Extranjero sin Establecimiento Permanente en México'],
            ['key_sat' => '611', 'description' => 'Ingresos por Dividendos (socios y accionistas)'],
            ['key_sat' => '612', 'description' => 'Personas Físicas con Actividades Empresariales y Profesionales'],
            ['key_sat' => '614', 'description' => 'Ingresos por intereses'],
            ['key_sat' => '615', 'description' => 'Régimen de los ingresos por obtención de premios'],
            ['key_sat' => '616', 'description' => 'Sin obligaciones fiscales'],
            ['key_sat' => '620', 'description' => 'Sociedades Cooperativas de Producción que optan por diferir sus ingresos'],
            ['key_sat' => '621', 'description' => 'Incorporación Fiscal'],
            ['key_sat' => '622', 'description' => 'Actividades Agrícolas, Ganaderas, Silvícolas y Pesqueras'],
            ['key_sat' => '623', 'description' => 'Opcional para Grupos de Sociedades'],
            ['key_sat' => '624', 'description' => 'Coordinados'],
            ['key_sat' => '625', 'description' => 'Régimen de las Actividades Empresariales con ingresos a través de Plataformas Tecnológicas'],
            ['key_sat' => '626', 'description' => 'Régimen Simplificado de Confianza']
        ];

        foreach ($fiscalRegimens as $fiscalRegimen) {
            FiscalRegimen::create([
                'key_sat' => $fiscalRegimen['key_sat'],
                'description' => $fiscalRegimen['description']
            ]);
        }
    }
}


