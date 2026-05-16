<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBrochureAndLayoutToProjects extends Migration
{
    public function up()
    {
        $fields = [
            'brochure' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'robots_meta'
            ],
            'project_layout' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'brochure'
            ],
        ];
        $this->forge->addColumn('projects', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('projects', ['brochure', 'project_layout']);
    }
}
