<?php

namespace App\Services;

use App\Models\ETicketModel;
use Config\Database;

class TicketService
{
    public function issueTicketsForBooking(int $bookingId): void
    {
        $db = Database::connect();
        $eTicketModel = new ETicketModel();

        $booking = $db->table('bookings')
            ->select('bookings.*, users.name AS customer_name, users.email AS customer_email')
            ->join('users', 'users.id = bookings.user_id')
            ->where('bookings.id', $bookingId)
            ->get()
            ->getRowArray();

        $items = $db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray();

        foreach ($items as $item) {
            for ($i = 0; $i < (int) $item['quantity']; $i++) {
                $ticketCode = 'ETIX-' . strtoupper(bin2hex(random_bytes(4)));
                $qrToken = bin2hex(random_bytes(32)); // 64-char random cryptographic token

                $eTicketModel->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $booking['customer_name'],
                    'attendee_email'  => $booking['customer_email'],
                    'qr_token'        => $qrToken,
                    'status'          => 'Valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
