<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFolderToMedia extends Migration
{
    public function up()
    {
        $this->forge->addColumn('media', [
            'folder' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'default'    => 'General',
                'after'      => 'file_type',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('media', 'folder');
    }
}
