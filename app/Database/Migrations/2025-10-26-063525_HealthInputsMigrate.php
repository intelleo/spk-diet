<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class HealthInputsMigrate extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_input' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_user' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'usia' => [
                'type' => 'INT',
                'constraint' => 3,
                'unsigned' => true,
            ],
            'jenis_kelamin' => [
                'type' => 'ENUM',
                'constraint' => ['L', 'P'],
            ],
            'berat_badan' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'unsigned' => true,
            ],
            'tinggi_badan' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
                'unsigned' => true,
            ],
            'kadar_gula_darah' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'td_sistolik' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'td_diastolik' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'tanggal_input' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_input', true);
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->createTable('health_inputs');
    }

    public function down()
    {
        $this->forge->dropTable('health_inputs');
    }
}
