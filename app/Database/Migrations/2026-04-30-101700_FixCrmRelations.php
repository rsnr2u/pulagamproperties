<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixCrmRelations extends Migration
{
    public function up()
    {
        // 1. Add enquiry_id to customers table
        if (!$this->db->fieldExists('enquiry_id', 'customers')) {
            $this->forge->addColumn('customers', [
                'enquiry_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'company_id'],
            ]);
            $this->forge->addKey('customers', 'enquiry_id');
        }

        // 2. Add missing columns to bookings table
        $bookingFields = [];
        if (!$this->db->fieldExists('customer_id', 'bookings')) {
            $bookingFields['customer_id'] = ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'enquiry_id'];
        }
        if (!$this->db->fieldExists('payment_mode', 'bookings')) {
            $bookingFields['payment_mode'] = ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'booking_date'];
        }
        if (!$this->db->fieldExists('reference_id', 'bookings')) {
            $bookingFields['reference_id'] = ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'payment_mode'];
        }
        if (!$this->db->fieldExists('status', 'bookings')) {
            $bookingFields['status'] = ['type' => 'ENUM', 'constraint' => ['pending', 'converted', 'cancelled'], 'default' => 'pending', 'after' => 'reference_id'];
        }

        if (!empty($bookingFields)) {
            $this->forge->addColumn('bookings', $bookingFields);
        }
    }

    public function down()
    {
        // Not strictly necessary for this fix but good practice
        $this->forge->dropColumn('customers', 'enquiry_id');
        $this->forge->dropColumn('bookings', ['customer_id', 'payment_mode', 'reference_id', 'status']);
    }
}
