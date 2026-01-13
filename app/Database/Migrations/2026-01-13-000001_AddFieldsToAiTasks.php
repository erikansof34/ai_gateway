<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFieldsToAiTasks extends Migration
{
    public function up()
    {
        $this->forge->addColumn('ai_tasks', [
            'status' => [
                'type'       => 'BOOLEAN',
                'default'    => true,
                'null'       => false,
                'after'      => 'name',
            ],
            'sla' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'status',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('ai_tasks', ['status', 'sla']);
    }
}
