<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModelMapModel extends Model
{
    protected $table = 'task_model_map';
    protected $primaryKey = 'id';
    protected $allowedFields = ['task_id', 'model_id', 'priority', 'active'];
    protected $useTimestamps = false;
}
