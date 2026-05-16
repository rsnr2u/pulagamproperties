<?php

namespace App\Models;

use CodeIgniter\Model;

class PlotAllotmentModel extends Model
{
    protected $table            = 'plot_allotments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id', 'project_id', 'plot_id', 'customer_id', 
        'allotment_date', 'total_price', 'booking_status', 'notes'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Joins (Helpers)
    public function getAllotments()
    {
        return $this->select('plot_allotments.*, projects.title as project_title, project_plots.plot_number, project_plots.facing, customers.name as customer_name, customers.phone as customer_phone')
                    ->join('projects', 'projects.id = plot_allotments.project_id')
                    ->join('project_plots', 'project_plots.id = plot_allotments.plot_id')
                    ->join('customers', 'customers.id = plot_allotments.customer_id')
                    ->orderBy('plot_allotments.created_at', 'DESC')
                    ->findAll();
    }
}
