<?php

namespace Modules\Contract\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Contract\Models\Company;

class CompanyTableSeeder extends Seeder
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
            ['key' => 'Xiaomi', 'name' => 'Xiaomi'],
            ['key' => 'Imile', 'name' => 'Imile'],
            ['key' => 'DAHUA', 'name' => 'DAHUA'],
            ['key' => 'PUMA', 'name' => 'PUMA'],
            ['key' => 'GAC', 'name' => 'GAC'],
        ];

        foreach ($companies as $company) {
            Company::create([
                'key' => $company['key'],
                'name' => $company['name']
            ]);
        }
    }
}
