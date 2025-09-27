<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Dtos\PermissionAll;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $permissions = PermissionAll::getPermissions();

        foreach ($permissions as $module) {
            foreach ($module['permissions'] as $permission) {
                Permission::create([
                    'name' => $permission
                ]);
            }
        }
    }
}
