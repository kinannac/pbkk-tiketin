<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketCategoryModel;
use App\Models\BookingModel;

class BookingController extends BaseController
{
    public function detail($slug)
    {
        $eventModel  = new EventModel();
        $ticketModel = new TicketCategoryModel();

        $event = $eventModel->getEventBySlug($slug);
        if (!$event) {
            return redirect()->to('/')->with('error', 'Acara tidak ditemukan.');
        }

        $tickets = $ticketModel->where('event_id', $event['id'])
                               ->where('status', 'active')
                               ->orderBy('price', 'ASC')
                               ->findAll();

        return view('booking/detail', [
            'event'   => $event,
            'tickets' => $tickets
        ]);
    }

    public function checkout()
    {
        $db          = \Config\Database::connect();
        $ticketModel = new TicketCategoryModel();
        $bookingModel = new BookingModel();

        $ticketCategoryId = $this->request->getPost('ticket_category_id');
        $quantity         = (int) $this->request->getPost('quantity');
        $paymentMethod    = $this->request->getPost('payment_method') ?? 'QRIS';

        $ticket = $ticketModel->find($ticketCategoryId);
        if (!$ticket || $quantity < 1) {
            return redirect()->back()->with('error', 'Kategori tiket atau jumlah tidak valid.');
        }

        $available = $ticket['quota'] - $ticket['sold_qty'] - $ticket['reserved_qty'];
        if ($quantity > $available) {
            return redirect()->back()->with('error', 'Sisa kuota tiket tidak mencukupi (Tersisa: ' . $available . ').');
        }

        if ($quantity > $ticket['max_per_order']) {
            return redirect()->back()->with('error', 'Maksimal pembelian per transaksi adalah ' . $ticket['max_per_order'] . ' tiket.');
        }

        $subtotal    = $ticket['price'] * $quantity;
        $adminFee    = 5000.00;
        $totalAmount = $subtotal + $adminFee;
        $bookingCode = 'BKG-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $now         = date('Y-m-d H:i:s');

        $db->transStart();

        // 1. Insert ke bookings
        $bookingId = $bookingModel->insert([
            'booking_code' => $bookingCode,
            'user_id'      => session()->get('user_id'),
            'event_id'     => $ticket['event_id'],
            'booking_date' => $now,
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => 0,
            'total_amount' => $totalAmount,
            'status'       => 'Paid',
            'expired_at'   => date('Y-m-d H:i:s', strtotime('+1 hour')),
        ]);

        // 2. Insert ke booking_items
        $db->table('booking_items')->insert([
            'booking_id'         => $bookingId,
            'ticket_category_id' => $ticket['id'],
            'quantity'           => $quantity,
            'unit_price'         => $ticket['price'],
            'subtotal'           => $subtotal,
        ]);
        $bookingItemId = $db->insertID();

        // 3. Insert ke payments
        $db->table('payments')->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => 'PAY-' . strtoupper(uniqid()),
            'payment_method'    => $paymentMethod,
            'amount'            => $totalAmount,
            'payment_status'    => 'Paid',
            'paid_at'           => $now,
        ]);

        // 4. Generate e_tickets sejumlah quantity
        for ($i = 1; $i <= $quantity; $i++) {
            $db->table('e_tickets')->insert([
                'booking_item_id' => $bookingItemId,
                'ticket_code'     => 'ETIX-' . strtoupper(substr(uniqid(), -6)) . '-' . $i,
                'attendee_name'   => session()->get('name'),
                'attendee_email'  => session()->get('email'),
                'qr_token'        => hash('sha256', $bookingCode . '-' . $i . '-' . uniqid()),
                'status'          => 'Valid',
                'issued_at'       => $now,
            ]);
        }

        // 5. Update sold_qty di ticket_categories
        $ticketModel->update($ticket['id'], [
            'sold_qty' => $ticket['sold_qty'] + $quantity
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pemesanan.');
        }

        return redirect()->to('/my-tickets')->with('success', 'Pemesanan berhasil! Kode Booking: ' . $bookingCode);
    }

    public function myTickets()
    {
        $db     = \Config\Database::connect();
        $userId = session()->get('user_id');

        $bookings = $db->table('bookings b')
            ->select('b.*, e.event_name, e.event_date, e.start_time, e.venue, tc.ticket_name, bi.quantity')
            ->join('events e', 'e.id = b.event_id')
            ->join('booking_items bi', 'bi.booking_id = b.id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->where('b.user_id', $userId)
            ->orderBy('b.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $rawEtickets = $db->table('e_tickets et')
            ->select('et.*, bi.booking_id, b.booking_code, e.event_name, e.event_date, e.start_time, e.venue, tc.ticket_name')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->where('b.user_id', $userId)
            ->orderBy('b.created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Kelompokkan E-Ticket berdasarkan Kode Booking (1 transaksi = 1 grup kartu)
        $groupedTickets = [];
        foreach ($rawEtickets as $et) {
            $code = $et['booking_code'];
            if (!isset($groupedTickets[$code])) {
                $groupedTickets[$code] = [
                    'booking_code' => $code,
                    'event_name'   => $et['event_name'],
                    'event_date'   => $et['event_date'],
                    'start_time'   => $et['start_time'],
                    'venue'        => $et['venue'],
                    'ticket_name'  => $et['ticket_name'],
                    'items'        => [],
                ];
            }
            $groupedTickets[$code]['items'][] = $et;
        }

        return view('booking/my_tickets', [
            'bookings'       => $bookings,
            'groupedTickets' => $groupedTickets,
        ]);
    }
}