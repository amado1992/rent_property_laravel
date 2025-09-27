<?php

namespace Modules\CompanyAnnex\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\CompanyAnnex\Models\StatusCompany;

class StatusCompanyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $companies = [
            ['key' => 'PENDING', 'name' => 'Pendiente, no firmado por la empresa.', 'description' => 'Anexo en amarillo que no ha sido firmado por la empresa China, y no se ha podido facturar. En resumen, la empresa China no ha firmado el anexo y no ha dado el dinero de la renta al cliente que renta.'],
            ['key' => 'EXPIRES', 'name' => 'Vence el contrato de renta y la empresa no lo renovará.', 'description' => 'Anexo en rojo que va ha vencer o expirar el contrato de renta y la empresa China no lo renovará. En resumen el cliente debe entregar el apartamento o propiedad rentada y solicitar al propietario la devolución de los depósitos en garantía. Una vez finalizado el contrato con el cliente, el mismo debe recordar al propietario cada semana la devolución de los depósitos en garantía en caso que aún el propietario no se lo haya devuelto.'],
            ['key' => 'NONE', 'name' => 'Ninguno', 'description' => 'Sin estado.']
        ];

        foreach ($companies as $company) {
            StatusCompany::create([
                'key' => $company['key'],
                'name' => $company['name'],
                'description' => $company['description']
            ]);
        }
    }
}
