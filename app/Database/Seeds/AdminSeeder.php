<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Get the User Provider (UserModel)
        $users = auth()->getProvider();

        $user = new User([
            'username' => 'admin',
            'email'    => 'admin@inventori.local',
            'password' => 'admin123',
        ]);

        $users->save($user);

        // Get the saved user with ID
        $user = $users->findById($users->getInsertID());

        // Activate the user
        $user->activate();
    }
}
