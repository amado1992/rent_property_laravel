<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Modules\User\Models\User;

class UserDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        $this->call(RolTableSeeder::class);
        $this->call(PermissionTableSeeder::class);
        $this->call(RoleHasPermissionTableSeeder::class);

        $user = User::create([
            'name' => 'Administrador',
            'last_name' => 'del Sistema',
            'email' => 'admin@magno.com',
            'email_verified_at' => now(),
            'password' => 'Admin1234',
            'remember_token' => Str::random(10),
            'phone' => 5524142141,
            'status' => 'Activo'
        ]);
        $user->assignRole('Super Administrador');

        $elvira = User::create([
            'name' => 'Elvira',
            'last_name' => 'Espinosa',
            'email' => 'elvira_espinosa@coldwellbanker.com.mx',
            'email_verified_at' => now(),
            'password' => 'Espino2025#',
            'remember_token' => Str::random(10),
            'phone' => 5524142141,
            'status' => 'Activo'
        ]);
        $elvira->assignRole('Super Administrador');

        $raul = User::create([
            'name' => 'Raul',
            'last_name' => 'Badillo',
            'email' => 'raul_badillo@coldwellbanker.com.mx',
            'email_verified_at' => now(),
            'password' => 'Badi2025#',
            'remember_token' => Str::random(10),
            'phone' => 5524142141,
            'status' => 'Activo'
        ]);
        $raul->assignRole('Super Administrador');

        $e_sanchez = User::create([
            'name' => 'E',
            'last_name' => 'Sanchez',
            'email' => 'e_sanchez@colwellbanker.com.mx',
            'email_verified_at' => now(),
            'password' => 'Sanc2025#',
            'remember_token' => Str::random(10),
            'phone' => 5524142141,
            'status' => 'Activo'
        ]);
        $e_sanchez->assignRole('Super Administrador');

        Artisan::call('passport:install');
    }
}
