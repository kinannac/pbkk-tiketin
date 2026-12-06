<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'booking_code', 'user_id', 'event_id', 'booking_date',
        'subtotal', 'admin_fee', 'discount', 'total_amount', 'status', 'expired_at'
    ];

    public function getBookingsWithDetails($userId = null)
    {
        $builder = $this->select('bookings.*, events.event_name, events.event_date, events.start_time, events.venue, users.name as customer_name, users.email as customer_email')
                        ->join('events', 'events.id = bookings.event_id')
                        ->join('users', 'users.id = bookings.user_id')
                        ->orderBy('bookings.created_at', 'DESC');

        if ($userId !== null) {
            $builder->where('bookings.user_id', $userId);
        }

        return $builder->findAll();
    }
}