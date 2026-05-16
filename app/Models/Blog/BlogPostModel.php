<?php

namespace App\Models\Blog;

use CodeIgniter\Model;

class BlogPostModel extends Model
{
    protected $table = 'blog_posts';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id', 'title', 'slug', 'content', 'excerpt', 'featured_image', 'status',
        'meta_title', 'meta_description', 'meta_keywords', 'focus_keyword', 'canonical_url', 'robots_meta',
        'og_title', 'og_description', 'og_image', 'published_at', 'schema_markup'
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'id'    => 'permit_empty',
        'title' => 'required|min_length[5]|max_length[255]',
        'slug'  => 'required|is_unique[blog_posts.slug,id,{id}]',
        'content' => 'required'
    ];

    /**
     * Get posts with category info
     */
    public function getPostsWithCategory($status = null)
    {
        $builder = $this->select('blog_posts.*, blog_categories.name as category_name');
        $builder->join('blog_categories', 'blog_categories.id = blog_posts.category_id', 'left');
        if ($status) {
            $builder->where('blog_posts.status', $status);
        }
        return $builder->orderBy('blog_posts.created_at', 'DESC');
    }
}
