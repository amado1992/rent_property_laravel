<?php

namespace Modules\Expense\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Expense\Models\Mode;

class ModeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();
        $types = [
            ['key' => 'PROJECTION', 'name' => 'Proyección', 'description' => 'Proyección del próximo mes.'],
            ['key' => 'PAID', 'name' => 'Pagado', 'description' => 'Ya se pagó este servicio.'],
            ['key' => 'PENDING', 'name' => 'Pendiente', 'description' => 'Pendiente'],
            ['key' => 'EXPIRES', 'name' => 'Vencido', 'description' => 'Vencido'],
            ['key' => 'CANCELED', 'name' => 'Cancelado', 'description' => 'Cancelado'],
            ['key' => 'NONE', 'name' => 'Ninguno', 'description' => 'Ninguno']
        ];

        foreach ($types as $row) {
            Mode::create([
                'key' => $row['key'],
                'name' => $row['name'],
                'description' => $row['description'],
            ]);
        }
    }
}
