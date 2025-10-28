<?php

namespace App\Models;

use CodeIgniter\Model;

class DietFoodRecommendation extends Model
{
  protected $table = 'diet_food_recommendations';
  protected $primaryKey = 'id_food';
  protected $useAutoIncrement = true;
  protected $returnType = 'array';
  protected $useSoftDeletes = false;
  protected $protectFields = true;
  protected $allowedFields = ['jenis_diet', 'kategori', 'makanan'];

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
   * Get food recommendations by diet type
   */
  public function getByDietType(string $jenisDiet): array
  {
    return $this->where('jenis_diet', $jenisDiet)
      ->orderBy('kategori', 'ASC')
      ->findAll();
  }

  /**
   * Get allowed foods by diet type
   */
  public function getAllowedFoods(string $jenisDiet): array
  {
    $result = $this->where('jenis_diet', $jenisDiet)
      ->where('kategori', 'allowed')
      ->first();

    return $result ? explode(', ', $result['makanan']) : [];
  }

  /**
   * Get restricted foods by diet type
   */
  public function getRestrictedFoods(string $jenisDiet): array
  {
    $result = $this->where('jenis_diet', $jenisDiet)
      ->where('kategori', 'restricted')
      ->first();

    return $result ? explode(', ', $result['makanan']) : [];
  }
}
