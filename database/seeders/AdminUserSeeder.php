<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $email = 'admin@example.com';

        $user = User::where('email', $email)->first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => $email,
                'password' => bcrypt('secret'),
            ]);
        }

        $user->is_admin = true;
        $user->is_blocked = false;
        $user->save();

        echo "Admin user ready: {$user->email} (password: secret)\n";
    }
}
