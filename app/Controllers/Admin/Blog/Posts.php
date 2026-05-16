<?php

namespace App\Controllers\Admin\Blog;

use App\Controllers\BaseController;
use App\Models\Blog\BlogPostModel;
use App\Models\Blog\CategoryModel;
use App\Models\Blog\TagModel;

class Posts extends BaseController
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
        $data = [
            'title' => 'Blog Posts',
            'posts' => $this->postModel->getPostsWithCategory()->findAll()
        ];
        return view('admin/blog/posts/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Add Blog Post',
            'categories' => $this->categoryModel->findAll(),
            'tags'       => $this->tagModel->findAll()
        ];
        return view('admin/blog/posts/form', $data);
    }

    public function edit($id)
    {
        $post = $this->postModel->find($id);
        if (!$post) return redirect()->to('admin/blog/posts')->with('error', 'Post not found');

        $db = \Config\Database::connect();
        $selectedTags = $db->table('blog_post_tags')->where('post_id', $id)->get()->getResultArray();
        $tagIds = array_column($selectedTags, 'tag_id');

        $data = [
            'title'        => 'Edit Blog Post',
            'post'         => $post,
            'categories'   => $this->categoryModel->findAll(),
            'tags'         => $this->tagModel->findAll(),
            'selectedTags' => $tagIds
        ];
        return view('admin/blog/posts/form', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $rules = $this->postModel->getValidationRules();
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        $tags = $this->request->getPost('tags'); // Array of tag IDs
        
        // Handle Featured Image
        if ($this->request->getPost('featured_image')) {
            $data['featured_image'] = $this->request->getPost('featured_image');
        }
        $img = $this->request->getFile('featured_image');
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $newName = $img->getRandomName();
            $img->move(FCPATH . 'uploads/media', $newName);
            $data['featured_image'] = $newName;
        }

        // Handle OG Image
        if ($this->request->getPost('og_image')) {
            $data['og_image'] = $this->request->getPost('og_image');
        }
        $ogImg = $this->request->getFile('og_image');
        if ($ogImg && $ogImg->isValid() && !$ogImg->hasMoved()) {
            $newName = $ogImg->getRandomName();
            $ogImg->move(FCPATH . 'uploads/media', $newName);
            $data['og_image'] = $newName;
        }

        $db = \Config\Database::connect();
        $db->transStart();

        if ($id) {
            $this->postModel->update($id, $data);
            $postId = $id;
            $msg = 'Post updated successfully';
        } else {
            $postId = $this->postModel->insert($data);
            $msg = 'Post created successfully';
        }

        // Sync Tags
        $db->table('blog_post_tags')->where('post_id', $postId)->delete();
        if (!empty($tags) && is_array($tags)) {
            $tagData = [];
            foreach ($tags as $tagId) {
                $tagData[] = [
                    'post_id' => $postId,
                    'tag_id'  => $tagId
                ];
            }
            $db->table('blog_post_tags')->insertBatch($tagData);
        }

        $db->transComplete();

        return redirect()->to('admin/blog/posts')->with('success', $msg);
    }

    public function delete($id)
    {
        $this->postModel->delete($id);
        return redirect()->to('admin/blog/posts')->with('success', 'Post deleted successfully');
    }
}
