<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table            = 'projects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id', 'property_type_id', 'city_id', 'approval_type_id',
        'title', 'slug', 'property_type', 'pricing_type', 
        'price_per_unit', 'offer_price', 'area', 'area_unit', 
        'total_price', 'price_label', 'location', 'address', 
        'map_url', 'google_map_link', 'short_description', 'description', 
        'status', 'is_featured', 'total_plots', 'plot_sizes', 'approval_number',
        'meta_title', 'meta_description', 'meta_keywords', 'featured_image', 'homepage_banner', 'show_banner',
        'canonical_url', 'og_title', 'og_description', 'og_image', 'schema_markup', 'robots_meta',
        'brochure', 'project_layout', 'geo_region', 'geo_placename'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
