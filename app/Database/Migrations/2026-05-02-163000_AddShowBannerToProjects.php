<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddShowBannerToProjects extends Migration
{
    public function up()
    {
        $this->forge->addColumn('projects', [
            'show_banner' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'is_featured'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('projects', 'show_banner');
    }
}
