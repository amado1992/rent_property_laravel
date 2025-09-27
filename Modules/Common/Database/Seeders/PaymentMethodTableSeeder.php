<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\PaymentFormat;
use Modules\Common\Models\PaymentMethod;

class PaymentMethodTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $paymentMethods = [
            ['key_sat' => 'PUE', 'description' => 'Pago en una sola exhibición'],
            ['key_sat' => 'PPD', 'description' => 'Pago en parcialidades o diferido']
        ];

        foreach ($paymentMethods as $paymentMethod) {
            PaymentMethod::create([
                'key_sat' => $paymentMethod['key_sat'],
                'description' => $paymentMethod['description']
            ]);
        }
    }
}


