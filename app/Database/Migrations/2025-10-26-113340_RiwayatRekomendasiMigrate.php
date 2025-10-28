<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RiwayatRekomendasiMigrate extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_riwayat' => [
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
            'id_rekomendasi' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'waktu_cek' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'keterangan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_riwayat', true);
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_rekomendasi', 'diet_recommendations', 'id_rekomendasi', 'CASCADE', 'CASCADE');
        $this->forge->createTable('riwayat_rekomendasi');
    }

    public function down()
    {
        $this->forge->dropTable('riwayat_rekomendasi');
    }
}
