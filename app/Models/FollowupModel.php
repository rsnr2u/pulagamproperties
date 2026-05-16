<?php

namespace App\Models;

use CodeIgniter\Model;

class FollowupModel extends Model
{
    protected $table            = 'followups';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['enquiry_id', 'customer_id', 'follow_up_date', 'notes', 'status', 'created_by'];
    protected $useTimestamps    = true;
}
