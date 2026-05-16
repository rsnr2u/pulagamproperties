<?php

namespace App\Models;
use CodeIgniter\Model;

class ProjectHighlightModel extends Model
{
    protected $table            = 'project_highlights';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['project_id', 'highlight'];
    protected $useTimestamps    = false;
}
