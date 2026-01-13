<?php

namespace App\Models;

use CodeIgniter\Model;

class DomainModel extends Model
{
    protected $table = 'domains';
    protected $primaryKey = 'id';
    protected $allowedFields = ['domain', 'status'];
    protected $useTimestamps = false;
}
