<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHomepageBannerToProjects extends Migration
{
    public function up()
    {
        $fields = [
            'homepage_banner' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'featured_image'
            ],
        ];
        $this->forge->addColumn('projects', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('projects', 'homepage_banner');
    }
}
