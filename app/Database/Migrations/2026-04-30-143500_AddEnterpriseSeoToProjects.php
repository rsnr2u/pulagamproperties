<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEnterpriseSeoToProjects extends Migration
{
    public function up()
    {
        $fields = [
            'canonical_url' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'meta_keywords'
            ],
            'og_title' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'canonical_url'
            ],
            'og_description' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'og_title'
            ],
            'og_image' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
                'after' => 'og_description'
            ],
            'schema_markup' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'og_image'
            ],
            'robots_meta' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'default' => 'index, follow',
                'after' => 'schema_markup'
            ],
        ];
        $this->forge->addColumn('projects', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('projects', ['canonical_url', 'og_title', 'og_description', 'og_image', 'schema_markup', 'robots_meta']);
    }
}
