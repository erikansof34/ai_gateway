<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToAiModels extends Migration
{
    public function up()
    {
        $this->forge->addColumn('ai_models', [
            'status' => [
                'type'    => 'BOOLEAN',
                'default' => true,
                'null'    => false,
                'after'   => 'type',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('ai_models', ['status']);
    }
}
