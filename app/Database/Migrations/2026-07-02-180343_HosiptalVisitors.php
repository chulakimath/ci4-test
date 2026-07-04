<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class HosiptalVisitors extends Migration
{
    public function up()
    {
        //  "medical_number",
        // "visitor_name",
        // "visitor_mobile",
        // "address",
        // "place",
        // "city",
        // "state",
        // "country",
        // "pincode",
        // "email",
        // "visitor_image",
        // "visitor_created",
        // "visitor_updated",
        // "visitor_created_by",
        // "visitor_updated_by",
        $this->forge->addField([
            'id' => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
                "auto_increment" => true
            ],
            'medical_number' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'visitor_name' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'visitor_mobile' => [
                "type" => "VARCHAR",
                "constraint" => 15,
                "unique" => true
            ],
            'address' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'place' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'city' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'state' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'country' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'pincode' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'email' => [
                "type" => "VARCHAR",
                "null" => true,
                "constraint" => 255
            ],
            'age' => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
            ],
            'visitor_image' => [
                "type" => "VARCHAR",
                "constraint" => 255
            ],
            'visitor_created' => [
                "type" => "TIMESTAMP",
                "default" => new RawSql('CURRENT_TIMESTAMP'),
                "null" => true,
            ],
            'visitor_updated' => [
                "type" => "TIMESTAMP",
                "default" => new RawSql('CURRENT_TIMESTAMP'),
                "null" => true,
            ],
            'visitor_created_by' => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
            ],
            'visitor_updated_by' => [
                "type" => "INT",
                "constraint" => 5,
                "unsigned" => true,
            ]
        ]);
        $this->forge->addKey("id", true);
        $this->forge->createTable("hospital_visitors");
    }

    public function down()
    {
        //
    }
}
