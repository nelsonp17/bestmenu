<?php

namespace Database\Seeders\Central;

use App\Models\CentralUser;
use Illuminate\Database\Seeder;

class UserAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define los datos de los impuestos que deben existir
        $items = [
            [
                'name' => 'Álvaro Codina Monsalve',
                'email' => 'admin@example.com',
                'phone' => '675975453',
                'email_verified_at' => now(),
                'password' => bcrypt('123456'),
                'country_code' => '+34',
                'username' => "AlvaroCodina",
            ],
            [
                'name' => 'Nelson Portillo',
                'email' => 'nelsonportillo982@gmail.com',
                'phone' => '4242102539',
                'email_verified_at' => now(),
                'password' => bcrypt('nelsonportillo982@gmail.com'),
                'country_code' => '+58',
                'username' => "Nelson",
                'google2fa_secret' => 'A7Q7YOIXFRR6BSLG',
                'enable_f2a' => true,
            ]
        ];

        foreach ($items as $item) {
            CentralUser::updateOrCreate(
                ['email' => $item['email']],
                $item
            );
        }
    }
}
