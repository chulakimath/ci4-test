<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Prescription extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'appointment_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'comment'    => 'The appointment ID this prescription belongs to',
            ],
            'medical_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'symptoms' => [
                'type' => 'TEXT',
            ],
            'diagnosis' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'medications' => [
                'type' => 'TEXT',
            ],
            'instructions' => [
                'type' => 'TEXT',
            ],
            'doctor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'status' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
                'comment'    => '1=Active, 2=Inactive',
            ],
            'created_at' => [
                'type' => 'DATETIME',
            ],
            'updated_at' => [
                'type' => 'DATETIME',
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'updated_by' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
        ]);
        $this->forge->addKey("id", true);
        $this->forge->createTable("prescription");
    }

    public function down()
    {
        $this->forge->dropTable("prescription");
    }
}
