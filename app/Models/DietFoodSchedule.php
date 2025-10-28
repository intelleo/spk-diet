<?php

namespace App\Models;

use CodeIgniter\Model;

class DietFoodSchedule extends Model
{
  protected $table = 'diet_food_schedules';
  protected $primaryKey = 'id_menu';
  protected $useAutoIncrement = true;
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $protectFields = true;
  protected $allowedFields = ['jenis_diet', 'waktu_makan', 'menu', 'kalori'];

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  protected array $casts = [];
  protected array $castHandlers = [];

  protected $useTimestamps = true;
  protected $dateFormat = 'datetime';
  protected $createdField = 'created_at';
  protected $updatedField = 'updated_at';
  protected $deletedField = null;

  protected $validationRules = [];
  protected $validationMessages = [];
  protected $skipValidation = false;
  protected $cleanValidationRules = true;

  protected $beforeInsert = [];
  protected $afterInsert = [];
  protected $beforeUpdate = [];
  protected $afterUpdate = [];
  protected $beforeFind = [];
  protected $afterFind = [];
  protected $beforeDelete = [];
  protected $afterDelete = [];

  /**
   * Get schedule by diet type
   */
  public function getByDietType(string $jenisDiet): array
  {
    return $this->where('jenis_diet', $jenisDiet)
      ->orderBy('waktu_makan')
      ->findAll();
  }

  /**
   * Get total calories by diet type
   */
  public function getTotalCaloriesByDietType(string $jenisDiet): int
  {
    $result = $this->selectSum('kalori', 'total')
      ->where('jenis_diet', $jenisDiet)
      ->first();

    return (int)($result['total'] ?? 0);
  }

  /**
   * Get schedule with group by time
   */
  public function getScheduleByTime(string $jenisDiet): array
  {
    $schedules = $this->where('jenis_diet', $jenisDiet)->findAll();

    $grouped = [];
    foreach ($schedules as $schedule) {
      if (!isset($grouped[$schedule['waktu_makan']])) {
        $grouped[$schedule['waktu_makan']] = [];
      }
      $grouped[$schedule['waktu_makan']][] = $schedule;
    }

    return $grouped;
  }
}
