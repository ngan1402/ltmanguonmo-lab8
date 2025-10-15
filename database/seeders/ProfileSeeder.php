<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        User::all()->each(function($user) {
            Profile::create([
                'user_id' => $user->id,
                'address' => '123 Đường ABC',
                'phone' => '0123456789',
            ]);
        });
    }
}
