<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $exists = $db->table('users')
            ->where('email', 'admin@example.com')
            ->get()
            ->getRow();

        if ($exists) {
            return;
        }

        $db->table('users')->insert([
            'name'      => 'santosh',
            'email'     => 'santosh@gmail.com',
            'age'       => 26,
            'password'  => password_hash('Admin@123', PASSWORD_DEFAULT),
            'role_id'   => 1,
        ]);
    }
}
