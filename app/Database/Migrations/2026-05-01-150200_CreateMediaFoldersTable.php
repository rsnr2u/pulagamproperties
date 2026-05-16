<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMediaFoldersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'unique'     => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('media_folders');

        // Seed with defaults
        $db = \Config\Database::connect();
        $defaults = [
            ['name' => 'General', 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Projects', 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Blog', 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Latest Updates', 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Settings', 'created_at' => date('Y-m-d H:i:s')],
        ];
        $db->table('media_folders')->insertBatch($defaults);
    }

    public function down()
    {
        $this->forge->dropTable('media_folders');
    }
}
