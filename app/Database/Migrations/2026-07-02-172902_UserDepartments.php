<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UserDepartments extends Migration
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
            "user_id" => [
                "type" => "INT",
                "constraint" => 11,
            ],
            "department_id" => [
                "type" => "INT",
                "constraint" => 11,
            ],
            "status" => [
                "type" => "INT",
                "constraint" => 11,
                "default" => 1,
            ]
        ]);

        // Primary key
        $this->forge->addKey("id", true);

        // Create the table
        $this->forge->createTable("user_departments");
    }

    public function down()
    {
        $this->forge->dropTable("user_departments");
    }
}
