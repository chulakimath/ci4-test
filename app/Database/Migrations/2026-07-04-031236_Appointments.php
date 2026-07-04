<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Appointments extends Migration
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
            'medical_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'appointment_date' => [
                'type' => 'DATE',
            ],
            'appointment_time' => [
                'type' => 'TIME',
            ],
            'department_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'doctor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'status' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
                'comment'    => '1=Appointment,2=Completed,3=Cancelled,4=No Show',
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
        $this->forge->createTable("appointments");
    }

    public function down()
    {
        $this->forge->dropTable("appointments");
    }
}
