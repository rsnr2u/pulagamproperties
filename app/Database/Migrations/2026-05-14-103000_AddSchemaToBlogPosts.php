<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSchemaToBlogPosts extends Migration
{
    public function up()
    {
        $fields = [
            'schema_markup' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'robots_meta'
            ]
        ];
        $this->forge->addColumn('blog_posts', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('blog_posts', 'schema_markup');
    }
}
