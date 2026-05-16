<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPropertyTypeToPlotManagement extends Migration
{
    public function up()
    {
        $this->forge->addColumn('project_plots', [
            'property_type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'default' => 'plot',
                'after' => 'plot_number'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('project_plots', 'property_type');
    }
}
