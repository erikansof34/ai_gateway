<?php

namespace App\Models;

use CodeIgniter\Model;

class AiTaskModel extends Model
{
    protected $table = 'ai_tasks';
    protected $primaryKey = 'id';
    protected $allowedFields = ['code', 'name', 'status', 'sla'];
    protected $useTimestamps = false;
}
