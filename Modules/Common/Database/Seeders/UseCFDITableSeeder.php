<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\UseCFDI;

class UseCFDITableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $useCFDIS = [
            ['key_sat' => 'G01', 'description' => 'Adquisición de mercancías'],
            ['key_sat' => 'G02', 'description' => 'Devoluciones, descuentos o bonificaciones'],
            ['key_sat' => 'G03', 'description' => 'Gastos en general'],
            ['key_sat' => 'I01', 'description' => 'Construcciones'],
            ['key_sat' => 'I02', 'description' => 'Mobiliario y equipo de oficina por inversiones'],
            ['key_sat' => 'I03', 'description' => 'Equipo de transporte'],
            ['key_sat' => 'I04', 'description' => 'Equipo de computo y accesorios'],
            ['key_sat' => 'I05', 'description' => 'Dados, troqueles, moldes, matrices y herramental'],
            ['key_sat' => 'I06', 'description' => 'Comunicaciones telefónicas'],
            ['key_sat' => 'I07', 'description' => 'Comunicaciones satelitales'],
            ['key_sat' => 'I08', 'description' => 'Otra maquinaria y equipo'],
            ['key_sat' => 'D01', 'description' => 'Honorarios médicos, dentales y gastos hospitalarios'],
            ['key_sat' => 'D02', 'description' => 'Gastos médicos por incapacidad o discapacidad'],
            ['key_sat' => 'D03', 'description' => 'Gastos funerales'],
            ['key_sat' => 'D04', 'description' => 'Donativos'],
            ['key_sat' => 'D05', 'description' => 'Intereses reales efectivamente pagados por créditos hipotecarios (casa habitación)'],
            ['key_sat' => 'D06', 'description' => 'Aportaciones voluntarias al SAR'],
            ['key_sat' => 'D07', 'description' => 'Primas por seguros de gastos médicos'],
            ['key_sat' => 'D08', 'description' => 'Gastos de transportación escolar obligatoria'],
            ['key_sat' => 'D09', 'description' => 'Depósitos en cuentas para el ahorro, primas que tengan como base planes de pensiones'],
            ['key_sat' => 'D10', 'description' => 'Pagos por servicios educativos (colegiaturas)'],
            ['key_sat' => 'S01', 'description' => 'Sin efectos fiscales'],
            ['key_sat' => 'CP01', 'description' => 'Pagos'],
            ['key_sat' => 'CN01', 'description' => 'Nómina']

        ];

        foreach ($useCFDIS as $useCFDI) {
            UseCFDI::create([
                'key_sat' => $useCFDI['key_sat'],
                'description' => $useCFDI['description']
            ]);
        }
    }
}
