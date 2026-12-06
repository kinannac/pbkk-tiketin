<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\TicketCategoryModel;
use Config\Database;
use RuntimeException;

class BookingService
{
    /**
     * Membuat booking baru secara atomik (row-level locking)
     * Available = Quota - Reserved Qty - Sold Qty
     */
    public function createBooking(int $userId, int $eventId, array $items, float $adminFee = 5000.0, float $discount = 0.0): array
    {
        $db = Database::connect();
        $db->transException(true)->transStart();

        $ticketModel = new TicketCategoryModel();
        $bookingModel = new BookingModel();
        $itemModel = new BookingItemModel();

        $subtotal = 0.0;
        $preparedItems = [];

        foreach ($items as $item) {
            $ticketCatId = (int) $item['ticket_category_id'];
            $qty = (int) $item['quantity'];

            if ($qty <= 0) {
                throw new RuntimeException('Jumlah tiket minimal 1.');
            }

            // Lock baris kategori tiket untuk mencegah overselling
            $row = $db->query(
                'SELECT * FROM ticket_categories WHERE id = ? AND event_id = ? AND status = "active" FOR UPDATE',
                [$ticketCatId, $eventId]
            )->getRowArray();

            if (! $row) {
                throw new RuntimeException('Kategori tiket tidak tersedia.');
            }

            if ($qty > (int) $row['max_per_order']) {
                throw new RuntimeException("Maksimal pembelian untuk {$row['ticket_name']} adalah {$row['max_per_order']} tiket.");
            }

            $available = (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty'];
            if ($qty > $available) {
                throw new RuntimeException("Stok tiket {$row['ticket_name']} tidak mencukupi (tersisa {$available}).");
            }

            // Reservasi stok
            $db->table('ticket_categories')
                ->where('id', $ticketCatId)
                ->set('reserved_qty', 'reserved_qty + ' . $qty, false)
                ->update();

            $lineSubtotal = (float) $row['price'] * $qty;
            $subtotal += $lineSubtotal;

            $preparedItems[] = [
                'ticket_category_id' => $ticketCatId,
                'quantity'           => $qty,
                'unit_price'         => (float) $row['price'],
                'subtotal'           => $lineSubtotal,
            ];
        }

        $totalAmount = max(0, $subtotal + $adminFee - $discount);
        $bookingCode = 'TKT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $expiredAt = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $bookingId = $bookingModel->insert([
            'booking_code' => $bookingCode,
            'user_id'      => $userId,
            'event_id'     => $eventId,
            'booking_date' => date('Y-m-d H:i:s'),
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => $discount,
            'total_amount' => $totalAmount,
            'status'       => 'Pending',
            'expired_at'   => $expiredAt,
        ], true);

        foreach ($preparedItems as $pItem) {
            $pItem['booking_id'] = $bookingId;
            $itemModel->insert($pItem);
        }

        $db->transComplete();

        return [
            'booking_id'   => $bookingId,
            'booking_code' => $bookingCode,
            'total_amount' => $totalAmount,
            'expired_at'   => $expiredAt,
        ];
    }

    /**
     * Membatalkan booking yang kedaluwarsa dan melepas stok reservasi
     */
    public function releaseExpiredBookings(): int
    {
        $db = Database::connect();
        $now = date('Y-m-d H:i:s');

        $expiredBookings = $db->table('bookings')
            ->where('status', 'Pending')
            ->where('expired_at <', $now)
            ->get()
            ->getResultArray();

        $count = 0;
        foreach ($expiredBookings as $booking) {
            $db->transException(true)->transStart();

            $locked = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$booking['id']])->getRowArray();
            if ($locked && $locked['status'] === 'Pending') {
                $items = $db->table('booking_items')->where('booking_id', $locked['id'])->get()->getResultArray();
                foreach ($items as $item) {
                    $db->table('ticket_categories')
                        ->where('id', $item['ticket_category_id'])
                        ->set('reserved_qty', 'GREATEST(0, reserved_qty - ' . (int) $item['quantity'] . ')', false)
                        ->update();
                }

                $db->table('bookings')->where('id', $locked['id'])->update(['status' => 'Expired']);
                $db->table('payments')->where('booking_id', $locked['id'])->where('payment_status', 'Pending')->update(['payment_status' => 'Expired']);
                $count++;
            }

            $db->transComplete();
        }

        return $count;
    }
}
