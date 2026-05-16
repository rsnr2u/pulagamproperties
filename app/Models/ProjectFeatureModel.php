<?php

namespace App\Models;
use CodeIgniter\Model;

class ProjectFeatureModel extends Model
{
    protected $table            = 'project_features';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['project_id', 'feature'];
    protected $useTimestamps    = false;
}
