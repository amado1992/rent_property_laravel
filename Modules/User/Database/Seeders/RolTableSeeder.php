<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\Role;

class RolTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $roles = ['Super Administrador', 'Cliente', 'Administrador', 'Gerente', 'Técnico'];

        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }
    }
}
