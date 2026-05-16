<?php

namespace App\Models\Blog;

use CodeIgniter\Model;

class TagModel extends Model
{
    protected $table = 'blog_tags';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug'];
    protected $useTimestamps = true;
}
