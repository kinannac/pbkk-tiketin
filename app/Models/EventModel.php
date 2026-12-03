<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = [
        'organizer_id', 'category_id', 'event_name', 'slug',
        'description', 'poster', 'event_date', 'start_time',
        'end_time', 'venue', 'address', 'status'
    ];
    protected $useTimestamps  = true;
}