<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['customer_id', 'project_id', 'plot_id', 'amount', 'payment_date', 'payment_mode', 'reference_id', 'notes'];
    protected $useTimestamps    = false;
}
