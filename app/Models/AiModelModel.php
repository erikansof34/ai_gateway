<?php

namespace App\Models;

use CodeIgniter\Model;

class AiModelModel extends Model
{
    protected $table = 'ai_models';
    protected $primaryKey = 'id';
    protected $allowedFields = ['provider', 'model_id', 'cost_per_1k', 'type', 'status'];
    protected $useTimestamps = false;
}
