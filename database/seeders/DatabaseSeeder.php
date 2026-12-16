<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Users;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $userData = [
            [
                'user_id' => "US-0001",
                'user_name' => 'Super Admin',
                'user_email' => 'samueloliver760@gmail.com',
                'user_role_id' => 'RS-0001',
                'user_password' => bcrypt('mulutmerah'),
                'user_is_suspended' => false,
                'user_is_active' => true,
                'created_at' => Carbon::now('Asia/Jakarta')
            ],
            [
                'user_id' => "US-0002",
                'user_name' => 'Viewer',
                'user_email' => 'samoliforwork@gmail.com',
                'user_role_id' => 'RS-0002',
                'user_password' => bcrypt('tessting'),
                'user_is_suspended' => false,
                'user_is_active' => true,
                'created_at' => Carbon::now('Asia/Jakarta')
            ],
        ];

        foreach ($userData as $key => $val) {
            Users::create($val);
        }
    }
}
