<?php

namespace App\Models\Blog;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'blog_categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'description'];
    protected $useTimestamps = true;
}
