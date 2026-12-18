<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@trouvepro.ci'],
            [
                'name' => 'Admin',
                'password' => 'Admin@12345',
                'role' => User::ROLE_ADMIN,
                'phone' => '0747637563',
            ]
        );
    }
}