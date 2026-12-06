<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['order_code', 'user_id', 'event_id', 'quantity', 'total_price', 'status'];

    public function getOrdersWithDetails($userId = null)
    {
        $builder = $this->select('orders.*, events.title as event_title, events.event_date, events.location, users.name as user_name, users.email as user_email')
                        ->join('events', 'events.id = orders.event_id')
                        ->join('users', 'users.id = orders.user_id')
                        ->orderBy('orders.created_at', 'DESC');

        if ($userId !== null) {
            $builder->where('orders.user_id', $userId);
        }

        return $builder->findAll();
    }
}