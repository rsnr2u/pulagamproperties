<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateCrmTables extends Migration
{
    public function up()
    {
        // 1. Create customer_interactions table
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'customer_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['call', 'follow-up', 'meeting', 'note'], 'default' => 'note'],
            'message' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('company_id');
        $this->forge->addKey('customer_id');
        $this->forge->createTable('customer_interactions');

        // 2. Update customers table
        $this->forge->addColumn('customers', [
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1, 'after' => 'id'],
            'status' => ['type' => 'ENUM', 'constraint' => ['new', 'contacted', 'followup', 'booked', 'allotted'], 'default' => 'new'],
            'source' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'last_contact_date' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('customers', 'company_id');

        // 3. Update other tables for multi-tenancy
        $this->forge->addColumn('projects', [
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1, 'after' => 'id'],
        ]);
        $this->forge->addKey('projects', 'company_id');

        $this->forge->addColumn('project_plots', [
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1, 'after' => 'id'],
        ]);
        $this->forge->addKey('project_plots', 'company_id');

        $this->forge->addColumn('plot_allotments', [
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1, 'after' => 'id'],
        ]);
        $this->forge->addKey('plot_allotments', 'company_id');

        $this->forge->addColumn('invoices', [
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1, 'after' => 'id'],
        ]);
        $this->forge->addKey('invoices', 'company_id');

        $this->forge->addColumn('enquiries', [
            'company_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1, 'after' => 'id'],
        ]);
        $this->forge->addKey('enquiries', 'company_id');
    }

    public function down()
    {
        $this->forge->dropTable('customer_interactions');
        $this->forge->dropColumn('customers', ['company_id', 'status', 'source', 'notes', 'last_contact_date']);
        $this->forge->dropColumn('projects', 'company_id');
        $this->forge->dropColumn('project_plots', 'company_id');
        $this->forge->dropColumn('plot_allotments', 'company_id');
        $this->forge->dropColumn('invoices', 'company_id');
        $this->forge->dropColumn('enquiries', 'company_id');
    }
}
