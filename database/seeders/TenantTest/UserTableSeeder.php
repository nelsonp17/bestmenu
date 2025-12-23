<?php

namespace Database\Seeders\TenantTest;

use App\Enums\Ask;
use App\Enums\Role as EnumRole;
use App\Enums\Status;
use App\Models\Address;
use App\Models\TenantUser;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;


class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::findById(EnumRole::ADMIN, 'sanctum');
        $branchManagerRole = Role::findById(EnumRole::BRANCH_MANAGER, 'sanctum');
        $posOperatorRole = Role::findById(EnumRole::POS_OPERATOR, 'sanctum');
        $stuffRole = Role::findById(EnumRole::STUFF, 'sanctum');
        $waiterRole = Role::findById(EnumRole::WAITER, 'sanctum');

        $admin      = TenantUser::create([
            'name'              => 'John Doe',
            'email'             => 'admin@example.com',
            'phone'             => '1254875855',
            'username'          => 'admin',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 0,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
//        $admin->assignRole(EnumRole::ADMIN);

        $admin->assignRole($adminRole);

        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 10',
            'latitude'  => '23.8069',
            'longitude' => '90.3687',
            'user_id'   => $admin->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 1',
            'latitude'  => '23.7956',
            'longitude' => '90.3537',
            'user_id'   => $admin->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $customer = TenantUser::create([
            'name'              => 'Walking Customer',
            'email'             => 'walkingcustomer@example.com',
            'phone'             => '125444455',
            'username'          => 'default-customer',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 0,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO,
            'nif'               => 'nif'
        ]);
//        $customer->assignRole(EnumRole::CUSTOMER);

        $customer->assignRole($customerRole);

        Address::create([
            'label'      => 'Home',
            'address'    => 'Dhaka Bangladesh',
            'apartment'  => rand(0, 999) . ', Mirpur 2',
            'latitude'   => '23.7873',
            'longitude'  => '90.3514',
            'user_id'    => $customer->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'

        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 2',
            'latitude'  => '23.7948',
            'longitude' => '90.4143',
            'user_id'   => $customer->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $customerOne = TenantUser::create([
            'name'              => 'Will Smith',
            'email'             => 'customer@example.com',
            'phone'             => '125333344',
            'username'          => 'will-smith',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 0,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO,
            'nif'               => 'nif'
        ]);
//        $customerOne->assignRole(EnumRole::CUSTOMER);
        $customerOne->assignRole($customerRole);

        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 2',
            'latitude'  => '23.7948',
            'longitude' => '90.4143',
            'user_id'   => $customerOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 2',
            'latitude'  => '23.7873',
            'longitude' => '90.3514',
            'user_id'   => $customerOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $employeeOne = TenantUser::create([
            'name'              => 'Kiron Khan',
            'email'             => 'branchmanager@example.com',
            'phone'             => '1275333453',
            'username'          => 'kiron-khan1313',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 1,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $employeeOne->assignRole($branchManagerRole);

        Address::create([
            'label'      => 'Home',
            'address'    => 'Dhaka Bangladesh',
            'apartment'  => rand(0, 999) . ', Mirpur 2',
            'latitude'   => '23.7873',
            'longitude'  => '90.3514',
            'user_id'    => $employeeOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 1',
            'latitude'  => '23.7956',
            'longitude' => '90.3537',
            'user_id'   => $employeeOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province',
        ]);

        $employeeTwo = TenantUser::create([
            'name'              => 'Shohag Ali',
            'email'             => 'shohag@example.com',
            'phone'             => '1257654433',
            'username'          => 'shohag-ali3324',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 2,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $employeeTwo->assignRole($branchManagerRole);
        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 2',
            'latitude'  => '23.7948',
            'longitude' => '90.4143',
            'user_id'   => $employeeTwo->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 1',
            'latitude'  => '23.7821',
            'longitude' => '90.4161',
            'user_id'   => $employeeTwo->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $posOperatorOne = TenantUser::create([
            'name'              => 'Farha Israt ',
            'email'             => 'posoperator@example.com',
            'phone'             => '156873641',
            'username'          => 'farha-istat343',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 1,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $posOperatorOne->assignRole($posOperatorRole);
        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 2',
            'latitude'  => '23.7873',
            'longitude' => '90.3514',
            'user_id'   => $posOperatorOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 1',
            'latitude'  => '23.7956',
            'longitude' => '90.3537',
            'user_id'   => $posOperatorOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $posOperatorTwo = TenantUser::create([
            'name'              => 'Sahataz Afnan',
            'email'             => 'sahataz@example.com',
            'phone'             => '1249955570',
            'username'          => 'sahataz-afnan232',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 2,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $posOperatorTwo->assignRole($posOperatorRole);
        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 2',
            'latitude'  => '23.7948',
            'longitude' => '90.4143',
            'user_id'   => $posOperatorTwo->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 1',
            'latitude'  => '23.7821',
            'longitude' => '90.4161',
            'user_id'   => $posOperatorTwo->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $stuffOne = TenantUser::create([
            'name'              => 'Rohim Miya',
            'email'             => 'stuff@example.com',
            'phone'             => '1222224443',
            'username'          => 'rohim-miya768',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 1,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $stuffOne->assignRole($stuffRole);
        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 2',
            'latitude'  => '23.7873',
            'longitude' => '90.3514',
            'user_id'   => $stuffOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 1',
            'latitude'  => '23.7956',
            'longitude' => '90.3537',
            'user_id'   => $stuffOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $stuffTwo = TenantUser::create([
            'name'              => 'Kala Chan',
            'email'             => 'kala@example.com',
            'phone'             => '1238426043',
            'username'          => 'kala-chan890',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 2,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO
        ]);
        $stuffTwo->assignRole($stuffRole);
        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 2',
            'latitude'  => '23.7948',
            'longitude' => '90.4143',
            'user_id'   => $stuffTwo->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
        Address::create([
            'label'     => 'Work',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Gulshan 1',
            'latitude'  => '23.7821',
            'longitude' => '90.4161',
            'user_id'   => $stuffTwo->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);

        $waiterOne = TenantUser::create([
            'name'              => 'Jose Peres',
            'email'             => 'waiterone@gmail.com',
            'phone'             => '1222224443',
            'username'          => 'jose-perez768',
            'email_verified_at' => now(),
            'password'          => bcrypt('123456'),
            'branch_id'         => 2,
            'status'            => Status::ACTIVE,
            'country_code'      => '+880',
            'is_guest'          => Ask::NO,
            ]);
        $waiterOne->assignRole($waiterRole);
        Address::create([
            'label'     => 'Home',
            'address'   => 'Dhaka Bangladesh',
            'apartment' => rand(0, 999) . ', Mirpur 2',
            'latitude'  => '23.7873',
            'longitude' => '90.3514',
            'user_id'   => $waiterOne->id,
            'population' => 'population',
            'postal_code'=> 'postal_code',
            'province'   => 'province'
        ]);
    }
}
