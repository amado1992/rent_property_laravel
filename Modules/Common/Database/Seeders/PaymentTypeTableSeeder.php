<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\PaymentType;

class PaymentTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $paymentTypes = [
            ['key_sat' => '01', 'name' => 'Efectivo', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '02', 'name' => 'Cheque nominativo', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '03', 'name' => 'Transferencia electrónica de fondos', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '04', 'name' => 'Tarjeta de crédito', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '05', 'name' => 'Monedero electrónico', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '06', 'name' => 'Dinero electrónico', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '08', 'name' => 'Vales de despensa', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '12', 'name' => 'Dación en pago', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '13', 'name' => 'Pago por subrogación', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '14', 'name' => 'Pago por consignación', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '15', 'name' => 'Condonación', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '17', 'name' => 'Compensación', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '23', 'name' => 'Novación', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '24', 'name' => 'Confusión', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '25', 'name' => 'Remisión de deuda', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '26', 'name' => 'Prescripción o caducidad', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '27', 'name' => 'A satisfacción del acreedor', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '28', 'name' => 'Tarjeta de débito', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '29', 'name' => 'Tarjeta de servicios', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '30', 'name' => 'Aplicación de anticipos', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '31', 'name' => 'Intermediario pagos', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => '99', 'name' => 'Por definir', 'description' => '', 'payment_type_categories_id' => null],
            ['key_sat' => null, 'name' => 'Pago Móvil', 'description' => 'Pago mediante billetera móvil', 'payment_type_categories_id' => null],
            ['key_sat' => null, 'name' => 'Criptomonedas', 'description' => 'Pago con activos digitales', 'payment_type_categories_id' => null],
            ['key_sat' => null, 'name' => 'Domiciliación', 'description' => 'Cargo automático a cuenta bancaria', 'payment_type_categories_id' => null],
            [
                'name' => 'Mensual',
                'description' => 'Pago cada 30 días',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ],
            [
                'name' => 'Quincenal',
                'description' => 'Pago cada 15 días',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ],
            [
                'name' => 'Semanal',
                'description' => 'Pago cada 7 días (común en rentas vacacionales)',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ],
            [
                'name' => 'Trimestral',
                'description' => 'Pago cada 3 meses (para contratos comerciales)',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ],
            [
                'name' => 'Semestral',
                'description' => 'Pago cada 6 meses (con descuento por pago anticipado)',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ],
            [
                'name' => 'Anual',
                'description' => 'Pago único al año (para contratos de largo plazo)',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ],
            [
                'name' => 'Al Contado',
                'description' => 'Pago único al inicio del contrato',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ],
            [
                'name' => 'Variable',
                'description' => 'Fechas de pago acordadas entre las partes',
                'key_sat' => null,
                'payment_type_categories_id' => null
            ]
        ];

        foreach ($paymentTypes as $paymentType) {
            PaymentType::firstOrCreate(
                ['name' => $paymentType['name']],
                $paymentType
            );
        }

        Model::reguard();
    }
}
