<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Common\Database\Seeders\CommonDatabaseSeeder;
use Modules\CompanyAnnex\Database\Seeders\CompanyAnnexDatabaseSeeder;
use Modules\Configuration\Database\Seeders\ConfigurationDatabaseSeeder;
use Modules\Contract\Database\Seeders\ContractDatabaseSeeder;
use Modules\Expense\Database\Seeders\ExpenseDatabaseSeeder;
use Modules\Inventory\Database\Seeders\InventoryDatabaseSeeder;
use Modules\Product\Database\Seeders\CategoryTableSeeder;
use Modules\Product\Database\Seeders\ProductDatabaseSeeder;
use Modules\User\Database\Seeders\UserDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if ($this->command->confirm('Do you wish to fresh migration before seeding, it will clear all old data ?')) {
            // Call the php artisan migrate:refresh
            $this->command->call('migrate:fresh');
            $this->command->warn("Data cleared, starting from blank database.");
        }

        $this->call(CommonDatabaseSeeder::class);
        $this->call(ConfigurationDatabaseSeeder::class);
        $this->call(UserDatabaseSeeder::class);
        $this->call(CategoryTableSeeder::class);
        $this->call(ProductDatabaseSeeder::class);
        $this->call(ContractDatabaseSeeder::class);
        $this->call(CompanyAnnexDatabaseSeeder::class);
        $this->call(ExpenseDatabaseSeeder::class);
        $this->call(InventoryDatabaseSeeder::class);
    }
}
