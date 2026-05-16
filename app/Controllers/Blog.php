<?php

namespace App\Controllers;

use App\Models\Blog\BlogPostModel;
use App\Models\Blog\CategoryModel;
use App\Models\Blog\TagModel;

class Blog extends BaseController
{
    protected $postModel;
    protected $categoryModel;
    protected $tagModel;

    public function __construct()
    {
        $this->postModel = new BlogPostModel();
        $this->categoryModel = new CategoryModel();
        $this->tagModel = new TagModel();
    }

    public function index()
    {
        $posts = $this->postModel->getPostsWithCategory('published')->findAll();
        $db = \Config\Database::connect();
        
        foreach ($posts as &$post) {
            $post['tags'] = $db->table('blog_tags')
                ->select('blog_tags.*')
                ->join('blog_post_tags', 'blog_post_tags.tag_id = blog_tags.id')
                ->where('blog_post_tags.post_id', $post['id'])
                ->get()->getResultArray();
        }

        $data = [
            'title'      => 'Real Estate Blog & Market Insights',
            'blogs'      => $posts,
            'categories' => $this->categoryModel->findAll()
        ];
        
        // SEO Defaults for blog list
        $data['seo'] = [
            'title' => 'Blog | ' . get_setting('site_name', 'Real Estate'),
            'desc'  => 'Stay updated with the latest trends in luxury real estate, investment tips, and company updates.',
            'og_image' => base_url('assets/img/blog-banner.jpg')
        ];

        return view('frontend/blog', $data);
    }

    public function detail($slug)
    {
        $post = $this->postModel->getPostsWithCategory('published')->where('blog_posts.slug', $slug)->first();
        
        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();
        $tags = $db->table('blog_tags')
            ->select('blog_tags.*')
            ->join('blog_post_tags', 'blog_post_tags.tag_id = blog_tags.id')
            ->where('blog_post_tags.post_id', $post['id'])
            ->get()->getResultArray();

        $data = [
            'post'         => $post,
            'tags'         => $tags,
            'all_tags'     => $this->tagModel->findAll(),
            'recent_posts' => $this->postModel->where('status', 'published')->where('id !=', $post['id'])->limit(3)->findAll()
        ];

        // SEO Overrides
        $data['seo'] = [
            'title'            => $post['meta_title'] ?: $post['title'],
            'desc'             => $post['meta_description'] ?: substr(strip_tags($post['content']), 0, 160),
            'keywords'         => $post['meta_keywords'] ?: $post['focus_keyword'],
            'og_title'         => $post['og_title'] ?: $post['title'],
            'og_description'   => $post['og_description'] ?: $post['meta_description'],
            'og_image'         => $post['og_image'] ? base_url('uploads/media/' . $post['og_image']) : ($post['featured_image'] ? base_url('uploads/media/' . $post['featured_image']) : ''),
            'canonical'        => $post['canonical_url'] ?: current_url(),
            'robots'           => $post['robots_meta'],
            'schema'           => $post['schema_markup']
        ];

        return view('frontend/blog_detail', $data);
    }

    public function category($slug)
    {
        $category = $this->categoryModel->where('slug', $slug)->first();
        
        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $posts = $this->postModel->getPostsWithCategory('published')->where('category_id', $category['id'])->findAll();
        $db = \Config\Database::connect();
        
        foreach ($posts as &$post) {
            $post['tags'] = $db->table('blog_tags')
                ->select('blog_tags.*')
                ->join('blog_post_tags', 'blog_post_tags.tag_id = blog_tags.id')
                ->where('blog_post_tags.post_id', $post['id'])
                ->get()->getResultArray();
        }

        $data = [
            'category'   => $category,
            'blogs'      => $posts,
            'categories' => $this->categoryModel->findAll()
        ];

        $data['seo'] = [
            'title' => $category['name'] . ' Archives | ' . get_setting('site_name', 'Real Estate'),
            'desc'  => 'Browse all articles in ' . $category['name'] . '. Stay updated with the latest trends and insights.'
        ];

        return view('frontend/blog', $data);
    }
}
