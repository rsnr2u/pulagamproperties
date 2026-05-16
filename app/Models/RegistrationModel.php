<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistrationModel extends Model
{
    protected $table            = 'registrations';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['customer_id', 'plot_id', 'registration_date', 'notes'];
    protected $useTimestamps    = true;
}
