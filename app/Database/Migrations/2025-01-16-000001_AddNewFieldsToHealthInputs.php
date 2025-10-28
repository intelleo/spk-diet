<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNewFieldsToHealthInputs extends Migration
{
  public function up()
  {
    // Add new columns to health_inputs table
    $fields = [
      'kegiatan_harian' => [
        'type' => 'ENUM',
        'constraint' => ['rendah', 'sedang', 'tinggi'],
        'null' => true,
        'after' => 'td_diastolik'
      ],
      'alergi' => [
        'type' => 'TEXT',
        'null' => true,
        'after' => 'kegiatan_harian',
        'comment' => 'Comma-separated values: seafood,telur,susu,kacang,gluten'
      ],
      'riwayat_penyakit' => [
        'type' => 'TEXT',
        'null' => true,
        'after' => 'alergi',
        'comment' => 'Comma-separated values: kolesterol,asam_urat,maag,anemia,ginjal,diabetes_turunan,hipertensi_turunan'
      ]
    ];

    $this->forge->addColumn('health_inputs', $fields);
  }

  public function down()
  {
    // Remove columns if migration is rolled back
    $this->forge->dropColumn('health_inputs', ['kegiatan_harian', 'alergi', 'riwayat_penyakit']);
  }
}
