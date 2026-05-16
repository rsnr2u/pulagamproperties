<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerInteractionModel extends Model
{
    protected $table            = 'customer_interactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'company_id', 'customer_id', 'type', 'message', 'created_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // No updated_at for interactions

    // Relationships
    public function getByCustomer($customerId, $companyId = 1)
    {
        return $this->where('customer_id', $customerId)
                    ->where('company_id', $companyId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
