<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\Permission;
use Modules\User\Models\Role;

class RoleHasPermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $roleAdministrator = Role::findorFail(3);
        $roleAdministrator->syncPermissions(Permission::all());

        $roleManager = Role::findorFail(4);
        $roleManager->givePermissionTo([
            'user.users.read',
            'user.users.create',
            'user.roles.read',
            'user.roles.create'
        ]);

        $roleTechnical = Role::findorFail(5);
        $roleTechnical->givePermissionTo([
            'user.users.read',
            'user.roles.read'
        ]);
    }
}
