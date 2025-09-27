<?php

namespace Modules\Common\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\Common\Models\PaymentTypeCategory;

class CommonDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(CountryTableSeeder::class);
        $this->call(StateCountryTableSeeder::class);
        $this->call(MunicipalityTableSeeder::class);
        $this->call(LocationTableSeeder::class);
        $this->call(PostalCodeTableSeeder::class);
        $this->call(CologneTableSeeder::class);
        $this->call(CatalogueTableSeeder::class);
        $this->call(FiscalRegimenTableSeeder::class);
        $this->call(UseCFDITableSeeder::class);
        $this->call(PaymentFormatTableSeeder::class);
        $this->call(PaymentMethodTableSeeder::class);
        $this->call(UnitMeasurementTableSeeder::class);
        $this->call(BranchOfficeTableSeeder::class);

        $this->call(TypePropertieTableSeeder::class);
        $this->call(TypeUnitTableSeeder::class);
        $this->call(TypeLeaseTableSeeder::class);
        $this->call(SubTypeLeaseTableSeeder::class);
        $this->call(TypeServiceTableSeeder::class);
        $this->call(PaymentTypeCategoryTableSeeder::class);
        $this->call(PaymentTypeTableSeeder::class);
    }
}
