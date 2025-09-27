<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\BranchOffice;

class BranchOfficeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        BranchOffice::create([
            'name' => 'Magno',
            'serial' => 'C',
            'email' => 'magno@gmail.com',
            'phone' => '5611757944',
            'whatsapp' => '5611757944',
            'cologne_id' => '78234',
            'location_id' => '364',
            'municipality_id' => '1698',
            'state_country_id' => '15',
            'country_id' => '1',
            'postal_code_id' => '14881'
        ]);
    }
}
