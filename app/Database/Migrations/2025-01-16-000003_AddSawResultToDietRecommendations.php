<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSawResultToDietRecommendations extends Migration
{
  public function up()
  {
    $fields = [
      'saw_result' => [
        'type' => 'TEXT',
        'null' => true,
        'comment' => 'JSON data for SAW result including schedules and food recommendations'
      ]
    ];

    $this->forge->addColumn('diet_recommendations', $fields);
  }

  public function down()
  {
    $this->forge->dropColumn('diet_recommendations', ['saw_result']);
  }
}
