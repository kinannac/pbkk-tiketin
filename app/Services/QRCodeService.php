<?php

namespace App\Services;

use Config\Database;

class QRCodeService
{
    /**
     * Validasi & Check-in atomik untuk mencegah dua petugas memindai tiket bersamaan
     */
    public function verifyAndCheckIn(string $qrToken, int $officerId, int $eventId): array
    {
        $db = Database::connect();
        $db->transException(true)->transStart();

        $ticket = $db->query(
            'SELECT et.*, b.status AS booking_status, b.event_id, tc.ticket_name
             FROM e_tickets et
             JOIN booking_items bi ON bi.id = et.booking_item_id
             JOIN bookings b ON b.id = bi.booking_id
             JOIN ticket_categories tc ON tc.id = bi.ticket_category_id
             WHERE et.qr_token = ? FOR UPDATE',
            [$qrToken]
        )->getRowArray();

        if (! $ticket) {
            $db->transComplete();
            return ['valid' => false, 'message' => 'QR Token tidak dikenali / tiket palsu.'];
        }

        if ((int) $ticket['event_id'] !== $eventId) {
            $db->transComplete();
            return ['valid' => false, 'message' => 'Tiket ini bukan untuk acara yang sedang dipilih.'];
        }

        if ($ticket['booking_status'] !== 'Paid') {
            $db->transComplete();
            return ['valid' => false, 'message' => 'Pembayaran tiket belum lunas.'];
        }

        if ($ticket['status'] === 'Used') {
            $db->table('check_ins')->insert([
                'e_ticket_id'  => $ticket['id'],
                'officer_id'   => $officerId,
                'checkin_time' => date('Y-m-d H:i:s'),
                'status'       => 'Rejected',
            ]);
            $db->transComplete();
            return ['valid' => false, 'message' => 'DITOLAK: Tiket sudah pernah digunakan sebelumnya!'];
        }

        if ($ticket['status'] !== 'Valid') {
            $db->transComplete();
            return ['valid' => false, 'message' => 'Status tiket dibatalkan / tidak aktif.'];
        }

        // Tandai Used & catat check-in
        $db->table('e_tickets')->where('id', $ticket['id'])->update(['status' => 'Used']);
        $db->table('check_ins')->insert([
            'e_ticket_id'  => $ticket['id'],
            'officer_id'   => $officerId,
            'checkin_time' => date('Y-m-d H:i:s'),
            'status'       => 'Success',
        ]);

        $db->transComplete();

        return [
            'valid'   => true,
            'message' => 'CHECK-IN BERHASIL!',
            'ticket'  => [
                'ticket_code'   => $ticket['ticket_code'],
                'attendee_name' => $ticket['attendee_name'],
                'ticket_name'   => $ticket['ticket_name'],
            ],
        ];
    }
}
