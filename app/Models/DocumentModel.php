<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table            = 'documents';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['customer_id', 'plot_id', 'file_name', 'file_path', 'document_type'];
    protected $useTimestamps    = false;
}
