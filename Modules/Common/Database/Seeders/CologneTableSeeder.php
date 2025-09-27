<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\Cologne;

class CologneTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(CologneFirstTableSeeder::class);
        $this->call(CologneSecondTableSeeder::class);
        $this->call(CologneThirdTableSeeder::class);
    }
}
