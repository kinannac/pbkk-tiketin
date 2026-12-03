<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['booking_id', 'payment_reference', 'payment_method', 'amount', 'payment_status', 'paid_at'];
    protected $useTimestamps    = false;
}
