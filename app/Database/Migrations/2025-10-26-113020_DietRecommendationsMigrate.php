<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DietRecommendationsMigrate extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_rekomendasi' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'id_input' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'jenis_diet' => [
                'type' => 'ENUM',
                'constraint' => ['Diet Rendah Garam', 'Diet DM', 'Diet Rendah Kalori'],
            ],
            'target_kalori' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['baru', 'selesai'],
                'default' => 'baru',
            ],
            'tanggal_rekomendasi' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_rekomendasi', true);
        $this->forge->addForeignKey('id_input', 'health_inputs', 'id_input', 'CASCADE', 'CASCADE');
        $this->forge->createTable('diet_recommendations');
    }

    public function down()
    {
        $this->forge->dropTable('diet_recommendations');
    }
}
