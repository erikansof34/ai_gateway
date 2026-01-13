<?php

namespace App\Models;

use CodeIgniter\Model;

class TokenBalanceModel extends Model
{
    protected $table = 'token_balances';
    protected $primaryKey = 'domain_id';
    protected $allowedFields = ['domain_id', 'monthly_limit', 'tokens_used', 'reset_date'];
    protected $useTimestamps = false;
}
