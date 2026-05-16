<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectPlotModel extends Model
{
    protected $table            = 'project_plots';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id', 'project_id', 'plot_number', 'plot_size', 'size_unit', 
        'length', 'width', 'facing', 'status', 'property_type'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Relationships (Helpers)
    public function getProject(int $projectId)
    {
        return $this->db->table('projects')->where('id', $projectId)->get()->getRowArray();
    }
}
