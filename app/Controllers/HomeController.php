<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        $eventModel    = new EventModel();
        $categoryModel = new EventCategoryModel();

        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = $this->request->getGet('category');

        // Query dasar event berstatus 'published' beserta kategori, organizer, dan harga mulai
        $builder = $eventModel
            ->select('events.*, event_categories.category_name, users.name AS organizer_name, MIN(ticket_categories.price) AS min_price, SUM(ticket_categories.quota - ticket_categories.reserved_qty - ticket_categories.sold_qty) AS total_available')
            ->join('event_categories', 'event_categories.id = events.category_id', 'left')
            ->join('users', 'users.id = events.organizer_id', 'left')
            ->join('ticket_categories', 'ticket_categories.event_id = events.id AND ticket_categories.status = "active"', 'left')
            ->where('events.status', 'published')
            ->groupBy('events.id');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('events.event_name', $keyword)
                ->orLike('events.venue', $keyword)
                ->orLike('events.description', $keyword)
                ->groupEnd();
        }

        if (! empty($categoryId)) {
            $builder->where('events.category_id', (int) $categoryId);
        }

        $events = $builder->orderBy('events.event_date', 'ASC')->findAll();

        // Event Populer (berdasarkan tiket terjual terbanyak)
        $popularEvents = $eventModel
            ->select('events.*, event_categories.category_name, MIN(ticket_categories.price) AS min_price, COALESCE(SUM(ticket_categories.sold_qty), 0) AS total_sold')
            ->join('event_categories', 'event_categories.id = events.category_id', 'left')
            ->join('ticket_categories', 'ticket_categories.event_id = events.id AND ticket_categories.status = "active"', 'left')
            ->where('events.status', 'published')
            ->groupBy('events.id')
            ->orderBy('total_sold', 'DESC')
            ->limit(3)
            ->findAll();

        return view('home/index', [
            'title'            => 'TIKETIN - Online Ticket Booking & Management System',
            'categories'       => $categoryModel->findAll(),
            'events'           => $events,
            'popularEvents'    => $popularEvents,
            'selectedKeyword'  => $keyword,
            'selectedCategory' => $categoryId,
        ]);
    }
}