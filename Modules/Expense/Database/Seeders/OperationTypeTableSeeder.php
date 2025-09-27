<?php

namespace Modules\Expense\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Expense\Models\OperationType;

class OperationTypeTableSeeder extends Seeder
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
            ['key' => 'None', 'name' => 'Ninguno', 'description' => 'Ninguno'],
            ['key' => 'Collection', 'name' => 'Cobro', 'description' => 'Cobro'],
        ];

        foreach ($types as $row) {
            OperationType::create([
                'key' => $row['key'],
                'name' => $row['name'],
                'description' => $row['description'],
            ]);
        }
    }
}
