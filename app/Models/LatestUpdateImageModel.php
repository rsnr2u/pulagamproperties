<?php

namespace App\Models;

use CodeIgniter\Model;

class LatestUpdateImageModel extends Model
{
    protected $table            = 'latest_update_images';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['update_id', 'image_path', 'sort_order'];
}
