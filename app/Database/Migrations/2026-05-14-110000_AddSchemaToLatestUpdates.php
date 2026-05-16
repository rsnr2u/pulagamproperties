<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSchemaToLatestUpdates extends Migration
{
    public function up()
    {
        $fields = [
            'schema_markup' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'meta_description',
            ],
        ];
        $this->forge->addColumn('latest_updates', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('latest_updates', 'schema_markup');
    }
}
