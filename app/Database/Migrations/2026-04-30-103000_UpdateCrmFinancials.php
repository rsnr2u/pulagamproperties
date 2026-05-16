<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateCrmFinancials extends Migration
{
    public function up()
    {
        // 1. Add total_price to plot_allotments
        if (!$this->db->fieldExists('total_price', 'plot_allotments')) {
            $this->forge->addColumn('plot_allotments', [
                'total_price' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00, 'after' => 'allotment_date'],
            ]);
        }

        // 2. Add payment_mode and reference_id to payments if missing (check PaymentModel earlier)
        // I'll also add project_id and plot_id to payments if missing
        $paymentFields = [];
        if (!$this->db->fieldExists('project_id', 'payments')) {
            $paymentFields['project_id'] = ['type' => 'INT', 'constraint' => 11, 'null' => true, 'after' => 'customer_id'];
        }
        if (!$this->db->fieldExists('plot_id', 'payments')) {
            $paymentFields['plot_id'] = ['type' => 'INT', 'constraint' => 11, 'null' => true, 'after' => 'project_id'];
        }

        if (!empty($paymentFields)) {
            $this->forge->addColumn('payments', $paymentFields);
        }
    }

    public function down()
    {
        $this->forge->dropColumn('plot_allotments', 'total_price');
        $this->forge->dropColumn('payments', ['project_id', 'plot_id']);
    }
}
