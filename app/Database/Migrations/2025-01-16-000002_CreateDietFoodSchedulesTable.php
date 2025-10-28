<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDietFoodSchedulesTable extends Migration
{
  public function up()
  {
    // Tabel untuk menyimpan menu makanan per jenis diet
    $this->forge->addField([
      'id_menu' => [
        'type' => 'INT',
        'constraint' => 11,
        'unsigned' => true,
        'auto_increment' => true,
      ],
      'jenis_diet' => [
        'type' => 'VARCHAR',
        'constraint' => 100,
        'comment' => 'A1: Diet Rendah Garam, A2: Diet DM, A3: Diet Rendah Kalori'
      ],
      'waktu_makan' => [
        'type' => 'VARCHAR',
        'constraint' => 50,
        'comment' => 'Pagi, Snack Pagi, Siang, Snack Sore, Malam'
      ],
      'menu' => [
        'type' => 'TEXT',
        'comment' => 'Contoh menu'
      ],
      'kalori' => [
        'type' => 'INT',
        'constraint' => 11,
        'comment' => 'Estimasi kalori'
      ],
      'created_at' => [
        'type' => 'DATETIME',
        'null' => true,
      ],
      'updated_at' => [
        'type' => 'DATETIME',
        'null' => true,
      ],
    ]);

    $this->forge->addKey('id_menu', true);
    $this->forge->createTable('diet_food_schedules');

    // Tabel untuk menyimpan makanan yang boleh dihindari per jenis diet
    $this->forge->addField([
      'id_food' => [
        'type' => 'INT',
        'constraint' => 11,
        'unsigned' => true,
        'auto_increment' => true,
      ],
      'jenis_diet' => [
        'type' => 'VARCHAR',
        'constraint' => 100,
      ],
      'kategori' => [
        'type' => 'ENUM',
        'constraint' => ['allowed', 'restricted'],
        'comment' => 'allowed = boleh dikonsumsi, restricted = makanan yang dihindari'
      ],
      'makanan' => [
        'type' => 'TEXT',
        'comment' => 'Daftar makanan (dipisahkan koma)'
      ],
      'created_at' => [
        'type' => 'DATETIME',
        'null' => true,
      ],
      'updated_at' => [
        'type' => 'DATETIME',
        'null' => true,
      ],
    ]);

    $this->forge->addKey('id_food', true);
    $this->forge->createTable('diet_food_recommendations');
  }

  public function down()
  {
    $this->forge->dropTable('diet_food_schedules');
    $this->forge->dropTable('diet_food_recommendations');
  }
}
