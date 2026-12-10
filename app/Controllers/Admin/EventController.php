<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Models\BookingModel;

class EventController extends BaseController
{
    public function index()
    {
        $db     = \Config\Database::connect();
        $role   = session()->get('role_name');
        $userId = session()->get('user_id');

        if ($role === 'event_organizer') {
            $data['events'] = $db->table('events e')
                ->select('e.*, ec.category_name, u.name as organizer_name')
                ->join('event_categories ec', 'ec.id = e.category_id', 'left')
                ->join('users u', 'u.id = e.organizer_id', 'left')
                ->where('e.organizer_id', $userId)
                ->where('e.deleted_at', null)
                ->orderBy('e.created_at', 'DESC')
                ->get()
                ->getResultArray();
        } else {
            $eventModel = new EventModel();
            $data['events'] = $eventModel->getEventsWithDetails(false);
        }

        return view('admin/dashboard', $data);
    }

    public function create()
    {
        $db = \Config\Database::connect();
        $data['categories'] = $db->table('event_categories')->get()->getResultArray();
        return view('admin/event_form', $data);
    }

    public function store()
    {
        $eventModel = new EventModel();
        $eventName  = $this->request->getPost('event_name');
        $slug       = url_title($eventName, '-', true) . '-' . substr(uniqid(), -4);

        $eventId = $eventModel->insert([
            'organizer_id' => session()->get('user_id'),
            'category_id'  => $this->request->getPost('category_id'),
            'event_name'   => $eventName,
            'slug'         => $slug,
            'description'  => $this->request->getPost('description'),
            'event_date'   => $this->request->getPost('event_date'),
            'start_time'   => $this->request->getPost('start_time'),
            'end_time'     => $this->request->getPost('end_time'),
            'venue'        => $this->request->getPost('venue'),
            'address'      => $this->request->getPost('address'),
            'status'       => $this->request->getPost('status'),
        ]);

        // Otomatis buat kategori tiket pertama jika diisi langsung
        if ($this->request->getPost('ticket_name')) {
            $ticketModel = new TicketCategoryModel();
            $ticketModel->save([
                'event_id'      => $eventId,
                'ticket_name'   => $this->request->getPost('ticket_name'),
                'price'         => $this->request->getPost('price'),
                'quota'         => $this->request->getPost('quota'),
                'max_per_order' => $this->request->getPost('max_per_order') ?? 5,
                'status'        => 'active',
            ]);
        }

        return redirect()->to('/admin/dashboard')->with('success', 'Acara baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $db         = \Config\Database::connect();
        $eventModel = new EventModel();

        $data['event']      = $eventModel->find($id);
        $data['categories'] = $db->table('event_categories')->get()->getResultArray();
        return view('admin/event_form', $data);
    }

    public function update($id)
    {
        $eventModel = new EventModel();
        $eventModel->update($id, [
            'category_id' => $this->request->getPost('category_id'),
            'event_name'  => $this->request->getPost('event_name'),
            'description' => $this->request->getPost('description'),
            'event_date'  => $this->request->getPost('event_date'),
            'start_time'  => $this->request->getPost('start_time'),
            'end_time'    => $this->request->getPost('end_time'),
            'venue'       => $this->request->getPost('venue'),
            'address'     => $this->request->getPost('address'),
            'status'      => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/dashboard')->with('success', 'Data acara berhasil diperbarui!');
    }

    public function delete($id)
    {
        $eventModel = new EventModel();
        $eventModel->delete($id);
        return redirect()->to('/admin/dashboard')->with('success', 'Acara berhasil dihapus!');
    }

    // Manajemen Kategori Tiket per Event (VIP, Regular, dll)
    public function tickets($eventId)
    {
        $eventModel  = new EventModel();
        $ticketModel = new TicketCategoryModel();

        $data['event']   = $eventModel->find($eventId);
        $data['tickets'] = $ticketModel->where('event_id', $eventId)
                                       ->orderBy('price', 'ASC')
                                       ->findAll();
        return view('admin/event_tickets', $data);
    }

    public function deleteTicket($ticketId)
    {
        $ticketModel = new TicketCategoryModel();
        $ticket      = $ticketModel->find($ticketId);
        $ticketModel->delete($ticketId);
        return redirect()->to('/admin/events/' . $ticket['event_id'] . '/tickets')->with('success', 'Kategori tiket dihapus!');
    }

    public function storeTicket($eventId)
    {
        $ticketModel = new TicketCategoryModel();
        $ticketModel->save([
            'event_id'      => $eventId,
            'ticket_name'   => $this->request->getPost('ticket_name'),
            'price'         => $this->request->getPost('price'),
            'quota'         => $this->request->getPost('quota'),
            'max_per_order' => $this->request->getPost('max_per_order') ?? 5,
            'status'        => 'active',
        ]);

        return redirect()->to('/admin/events/' . $eventId . '/tickets')->with('success', 'Kategori tiket berhasil ditambahkan!');
    }

    public function bookings()
    {
        $db     = \Config\Database::connect();
        $role   = session()->get('role_name');
        $userId = session()->get('user_id');

        $builder = $db->table('bookings b')
            ->select('b.*, u.name as customer_name, e.event_name, tc.ticket_name, bi.quantity')
            ->join('users u', 'u.id = b.user_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('booking_items bi', 'bi.booking_id = b.id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->orderBy('b.created_at', 'DESC');

        // Filter khusus Event Organizer hanya untuk acaranya sendiri
        if ($role === 'event_organizer') {
            $builder->where('e.organizer_id', $userId);
        }

        $data['bookings'] = $builder->get()->getResultArray();
        return view('admin/bookings', $data);
    }
}