<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSlugToCategories extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        
        // Helper to check if column exists
        $addColumnIfMissing = function($table, $column, $definition) use ($db) {
            if (!$db->fieldExists($column, $table)) {
                $this->forge->addColumn($table, [$column => $definition]);
            }
        };

        $slugDef = [
            'type'       => 'VARCHAR',
            'constraint' => 255,
            'null'       => true,
            'after'      => 'name'
        ];

        $addColumnIfMissing('property_types', 'slug', $slugDef);
        $addColumnIfMissing('cities', 'slug', $slugDef);
        $addColumnIfMissing('approval_types', 'slug', $slugDef);
    }

    public function down()
    {
        // Not dropping for safety since some might have existed
    }
}
