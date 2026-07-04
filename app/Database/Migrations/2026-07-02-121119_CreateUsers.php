<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            "id" => [
                "type" => "INT",
                "constraint" => 11,
                "unsigned" => true,
                "auto_increment" => true,
            ],
            "name" => [
                "type" => "VARCHAR",
                "constraint" => 255,
            ],
            "email" => [
                "type" => "VARCHAR",
                "constraint" => 255,
            ],
            "age" => [
                "type" => "INT",
                "constraint" => 3,
            ],
            "password" => [
                "type" => "VARCHAR",
                "constraint" => 255,
            ],
            "role_id" => [
                "type" => "INT",
                "constraint" => 11,
            ]
        ]);

        // Primary key
        $this->forge->addKey("id", true);

        // Create the table
        $this->forge->createTable("users");
    }

    public function down()
    {
        $this->forge->dropTable("users");
    }
}
