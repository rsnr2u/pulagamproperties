<?php

namespace App\Models;
use CodeIgniter\Model;

class ProjectImageModel extends Model
{
    protected $table            = 'project_images';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['project_id', 'image', 'type', 'is_featured'];
    protected $useTimestamps    = false;
}
