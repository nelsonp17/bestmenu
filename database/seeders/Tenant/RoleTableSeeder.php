<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            ['name' => 'Admin'],
            ['name' => 'Waiter'],
            ['name' => 'Chef'],
            ['name' => 'Branch Manager'],
            ['name' => 'POS Operator'],
//            ['name' => 'Stuff'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name'], 'guard_name' => 'sanctum'],
                ['name' => $role['name']]
            );
        }
    }
}
