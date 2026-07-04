<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Departments extends Migration
{
    public function up()
    {
        $this->forge->addField([
            "id" => [
                "type" => "INT",
                "constraint" => 11,
                "auto_increment" => true,
                "unsigned" => true
            ],
            "name" => [
                "type" => "VARCHAR",
                "constraint" => "255",
            ],
            "status" => [
                "type" => "INT",
                "default" => 1,
            ],
        ]);
        $this->forge->addKey("id", true);
        $this->forge->createTable("departments");
    }

    public function down()
    {
        $this->forge->dropTable("departments");
    }
}
