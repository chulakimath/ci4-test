<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id' => 1,
                'name' => 'Admin'
            ],
            [
                'id' => 2,
                'name' => 'DOCTOR'
            ],
            [
                'id' => 3,
                'name' => 'SUBMANAGER'
            ],
            [
                'id' => 4,
                'name' => 'STAFF'
            ],
            [
                'id' => 5,
                'name' => 'OPERATOR'
            ]
        ];
        $this->db->table('roles')->truncate();
        $this->db->table('roles')->insertBatch($data);
    }
}
