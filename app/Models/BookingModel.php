<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['enquiry_id', 'customer_id', 'booking_amount', 'booking_date', 'payment_mode', 'reference_id', 'status', 'notes'];
    protected $useTimestamps    = true;
}
