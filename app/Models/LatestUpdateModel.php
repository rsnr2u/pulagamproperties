<?php

namespace App\Models;

use CodeIgniter\Model;

class LatestUpdateModel extends Model
{
    protected $table            = 'latest_updates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title', 'slug', 'content', 'hashtags', 'project_id', 
        'google_maps_link', 'external_link', 
        'meta_title', 'meta_description', 'schema_markup', 'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getLatestWithImages($limit = null)
    {
        $query = $this->select('latest_updates.*, projects.title as project_title')
                      ->join('projects', 'projects.id = latest_updates.project_id', 'left')
                      ->where('latest_updates.status', 'published')
                      ->orderBy('latest_updates.created_at', 'DESC');
        
        if ($limit) $query->limit($limit);
        
        $updates = $query->findAll();
        
        $imageModel = new LatestUpdateImageModel();
        foreach ($updates as &$update) {
            $update['images'] = $imageModel->where('update_id', $update['id'])->orderBy('sort_order', 'ASC')->findAll();
        }
        
        return $updates;
    }
}
