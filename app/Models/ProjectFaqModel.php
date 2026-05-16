<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectFaqModel extends Model
{
    protected $table            = 'project_faqs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['project_id', 'question', 'answer'];
    protected $useTimestamps    = false;
}
