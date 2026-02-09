<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\User\Models\User;

class UserDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

//        create admin
        User::query()->firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'admin',
                'mobile' => '09126060112',
                'password' => bcrypt('123456'),
                'is_active' => true,
                'role' => 'admin',
            ]
        );


//        create user
        User::query()->firstOrCreate(
            ['username' => 'user'],
            [
                'name' => 'user',
                'mobile' => '09126060220',
                'password' => bcrypt('123456'),
                'is_active' => true,
                'role' => 'user',
            ]
        );

    }
}
