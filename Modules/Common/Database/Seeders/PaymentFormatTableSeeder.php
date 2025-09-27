<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\PaymentFormat;

class PaymentFormatTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $paymentFormats = [
            ['key_sat' => '01', 'description' => 'Efectivo'],
            ['key_sat' => '02', 'description' => 'Cheque nominativo'],
            ['key_sat' => '03', 'description' => 'Transferencia electrónica de fondos'],
            ['key_sat' => '04', 'description' => 'Tarjeta de crédito'],
            ['key_sat' => '05', 'description' => 'Monedero electrónico'],
            ['key_sat' => '06', 'description' => 'Dinero electrónico'],
            ['key_sat' => '08', 'description' => 'Vales de despensa'],
            ['key_sat' => '12', 'description' => 'Dación en pago'],
            ['key_sat' => '13', 'description' => 'Pago por subrogación'],
            ['key_sat' => '14', 'description' => 'Pago por consignación'],
            ['key_sat' => '15', 'description' => 'Condonación'],
            ['key_sat' => '17', 'description' => 'Compensación'],
            ['key_sat' => '23', 'description' => 'Novación'],
            ['key_sat' => '24', 'description' => 'Confusión'],
            ['key_sat' => '25', 'description' => 'Remisión de deuda'],
            ['key_sat' => '26', 'description' => 'Prescripción o caducidad'],
            ['key_sat' => '27', 'description' => 'A satisfacción del acreedor'],
            ['key_sat' => '28', 'description' => 'Tarjeta de débito'],
            ['key_sat' => '29', 'description' => 'Tarjeta de servicios'],
            ['key_sat' => '30', 'description' => 'Aplicación de anticipos'],
            ['key_sat' => '31', 'description' => 'Intermediario pagos'],
            ['key_sat' => '99', 'description' => 'Por definir']
        ];

        foreach ($paymentFormats as $paymentFormat) {
            PaymentFormat::create([
                'key_sat' => $paymentFormat['key_sat'],
                'description' => $paymentFormat['description']
            ]);
        }
    }
}


