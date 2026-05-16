<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table            = 'invoices';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id', 'customer_id', 'plot_id', 'project_id', 
        'invoice_number', 'invoice_date', 'total_amount', 
        'paid_amount', 'balance_amount', 'payment_status'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Joins (Helpers)
    public function getInvoices()
    {
        return $this->select('invoices.*, customers.name as customer_name, project_plots.plot_number, projects.title as project_name')
                    ->join('customers', 'customers.id = invoices.customer_id')
                    ->join('project_plots', 'project_plots.id = invoices.plot_id')
                    ->join('projects', 'projects.id = invoices.project_id')
                    ->findAll();
    }
}
