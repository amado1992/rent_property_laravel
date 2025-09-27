<?php

namespace Modules\Product\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\Models\Category;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $categories = [
            ['key' => 'MERCHANDISE', 'name' => 'Mercancía'],
            ['key' => 'SERVICE', 'name' => 'Service'],
            ['key' => 'OFFICE_EXPENSES', 'name' => 'Office expenses'],
            ['key' => 'DINING_ROOM', 'name' => 'Dining room'],
            ['key' => 'MAINTENANCE_CLEANING', 'name' => 'Maintenance & cleaning'],
            ['key' => 'ELECTRIC', 'name' => 'Electric'],
            ['key' => 'TRANSPORT', 'name' => 'Transport'],
            ['key' => 'FIXED_EXPENSE', 'name' => 'Gasto fijo'],
            ['key' => 'DEPARTMENT', 'name' => 'Departamento'],
            ['key' => 'CARD', 'name' => 'Carro']
        ];

        foreach ($categories as $category) {
            Category::create([
                'key' => $category['key'],
                'name' => $category['name']
            ]);
        }
    }
}
