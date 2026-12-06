<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $allowedFields  = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description',
        'poster', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'status'
    ];
    protected $useSoftDeletes = true;

    public function getEventsWithDetails($onlyPublished = true)
    {
        $builder =$this->select('events.*, event_categories.category_name, users.name as organizer_name, MIN(ticket_categories.price) as min_price')
                        ->join('event_categories', 'event_categories.id = events.category_id')
                        ->join('users', 'users.id = events.organizer_id')
                        ->join('ticket_categories', 'ticket_categories.event_id = events.id AND ticket_categories.status = "active" AND ticket_categories.deleted_at IS NULL', 'left')
                        ->groupBy('events.id')
                        ->orderBy('events.event_date', 'ASC');

        if ($onlyPublished) {$builder->where('events.status', 'published');
        }

        return $builder->findAll();
    }

    public function getEventBySlug($slug)
    {
        return $this->select('events.*, event_categories.category_name, users.name as organizer_name')
                    ->join('event_categories', 'event_categories.id = events.category_id')
                    ->join('users', 'users.id = events.organizer_id')
                    ->where('events.slug', $slug)
                    ->first();
    }
}