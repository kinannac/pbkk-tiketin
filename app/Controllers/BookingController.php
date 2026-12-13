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

    // Tahap 1: Buat Booking berstatus Pending & Reservasi Stok (15 Menit)
    public function checkout()
    {
        $db           = \Config\Database::connect();
        $ticketModel  = new TicketCategoryModel();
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
        $expiredAt   = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $db->transStart();

        // 1. Insert bookings (Status: Pending)
        $bookingId = $bookingModel->insert([
            'booking_code' => $bookingCode,
            'user_id'      => session()->get('user_id'),
            'event_id'     => $ticket['event_id'],
            'booking_date' => $now,
            'subtotal'     => $subtotal,
            'admin_fee'    => $adminFee,
            'discount'     => 0,
            'total_amount' => $totalAmount,
            'status'       => 'Pending',
            'expired_at'   => $expiredAt,
        ]);

        // 2. Insert booking_items
        $db->table('booking_items')->insert([
            'booking_id'         => $bookingId,
            'ticket_category_id' => $ticket['id'],
            'quantity'           => $quantity,
            'unit_price'         => $ticket['price'],
            'subtotal'           => $subtotal,
        ]);

        // 3. Insert payments (Status: Pending)
        $db->table('payments')->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => 'PAY-' . strtoupper(uniqid()),
            'payment_method'    => $paymentMethod,
            'amount'            => $totalAmount,
            'payment_status'    => 'Pending',
            'created_at'        => $now,
        ]);

        // 4. Reservasi stok ke reserved_qty
        $ticketModel->update($ticket['id'], [
            'reserved_qty' => $ticket['reserved_qty'] + $quantity
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat pesanan.');
        }

        return redirect()->to('/booking/payment/' . $bookingCode)
                         ->with('success', 'Booking berhasil dibuat! Selesaikan pembayaran sebelum batas waktu habis.');
    }

    // Tahap 2: Halaman Instruksi Pembayaran
    public function payment($bookingCode)
    {
        $db     = \Config\Database::connect();
        $userId = session()->get('user_id');

        $booking = $db->table('bookings b')
            ->select('b.*, e.event_name, e.event_date, e.start_time, e.venue, tc.ticket_name, bi.quantity, bi.ticket_category_id, p.payment_method, p.payment_reference')
            ->join('events e', 'e.id = b.event_id')
            ->join('booking_items bi', 'bi.booking_id = b.id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('payments p', 'p.booking_id = b.id')
            ->where('b.booking_code', $bookingCode)
            ->where('b.user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$booking) {
            return redirect()->to('/my-tickets')->with('error', 'Data transaksi tidak ditemukan.');
        }

        // Cek otomatis apakah sudah kedaluwarsa (Expired)
        if ($booking['status'] === 'Pending' && strtotime($booking['expired_at']) < time()) {
            $this->releaseExpiredBooking($booking);
            return redirect()->to('/my-tickets')->with('error', 'Waktu pembayaran untuk kode ' . $bookingCode . ' telah habis (Expired). Stok tiket telah dikembalikan.');
        }

        if ($booking['status'] === 'Paid') {
            return redirect()->to('/my-tickets')->with('success', 'Transaksi ini sudah lunas.');
        }

        return view('booking/payment', ['booking' => $booking]);
    }

    // Tahap 3: Konfirmasi Pembayaran dengan Upload Bukti -> Paid & Generate E-Ticket
    public function confirmPayment()
    {
        $db           = \Config\Database::connect();
        $ticketModel  = new TicketCategoryModel();
        $bookingModel = new BookingModel();

        $bookingCode = $this->request->getPost('booking_code');
        $userId      = session()->get('user_id');

        $booking = $db->table('bookings b')
            ->select('b.*, bi.id as booking_item_id, bi.ticket_category_id, bi.quantity')
            ->join('booking_items bi', 'bi.booking_id = b.id')
            ->where('b.booking_code', $bookingCode)
            ->where('b.user_id', $userId)
            ->get()
            ->getRowArray();

        if (!$booking || $booking['status'] !== 'Pending') {
            return redirect()->to('/my-tickets')->with('error', 'Transaksi tidak valid atau sudah diproses.');
        }

        // Validasi expired
        if (strtotime($booking['expired_at']) < time()) {
            $this->releaseExpiredBooking($booking);
            return redirect()->to('/my-tickets')->with('error', 'Batas waktu pembayaran telah habis (Expired).');
        }

        // Validasi file bukti pembayaran (wajib gambar JPG/PNG, maks 2MB)
        $validationRule = [
            'payment_proof' => [
                'label' => 'Bukti Pembayaran',
                'rules' => 'uploaded[payment_proof]|is_image[payment_proof]|mime_in[payment_proof,image/jpg,image/jpeg,image/png]|max_size[payment_proof,2048]',
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->with('error', 'Harap unggah file gambar bukti pembayaran yang valid (JPG/PNG, maks. 2MB).');
        }

        $proofFile = $this->request->getFile('payment_proof');
        if ($proofFile && $proofFile->isValid() && !$proofFile->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/proofs';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $newName = $bookingCode . '_' . $proofFile->getRandomName();
            $proofFile->move($uploadPath, $newName);
        }

        $now    = date('Y-m-d H:i:s');
        $ticket = $ticketModel->find($booking['ticket_category_id']);

        $db->transStart();

        // 1. Update status bookings -> Paid
        $bookingModel->update($booking['id'], ['status' => 'Paid']);

        // 2. Update status payments -> Paid
        $db->table('payments')->where('booking_id', $booking['id'])->update([
            'payment_status' => 'Paid',
            'paid_at'        => $now,
        ]);

        // 3. Pindahkan stok dari reserved_qty ke sold_qty
        $ticketModel->update($ticket['id'], [
            'reserved_qty' => max(0, $ticket['reserved_qty'] - $booking['quantity']),
            'sold_qty'     => $ticket['sold_qty'] + $booking['quantity'],
        ]);

        // 4. Generate e_tickets sesuai quantity
        for ($i = 1; $i <= $booking['quantity']; $i++) {
            $db->table('e_tickets')->insert([
                'booking_item_id' => $booking['booking_item_id'],
                'ticket_code'     => 'ETIX-' . strtoupper(substr(uniqid(), -6)) . '-' . $i,
                'attendee_name'   => session()->get('name'),
                'attendee_email'  => session()->get('email'),
                'qr_token'        => hash('sha256', $bookingCode . '-' . $i . '-' . uniqid()),
                'status'          => 'Valid',
                'issued_at'       => $now,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal memverifikasi pembayaran.');
        }

        return redirect()->to('/my-tickets')->with('success', 'Bukti pembayaran berhasil diverifikasi! E-Ticket Anda telah diterbitkan.');
    }

    // Pembatalan manual oleh customer saat masih Pending
    public function cancelBooking()
    {
        $db          = \Config\Database::connect();
        $bookingCode = $this->request->getPost('booking_code');
        $userId      = session()->get('user_id');

        $booking = $db->table('bookings b')
            ->select('b.*, bi.ticket_category_id, bi.quantity')
            ->join('booking_items bi', 'bi.booking_id = b.id')
            ->where('b.booking_code', $bookingCode)
            ->where('b.user_id', $userId)
            ->where('b.status', 'Pending')
            ->get()
            ->getRowArray();

        if ($booking) {
            $this->releaseExpiredBooking($booking, 'Cancelled');
            return redirect()->to('/my-tickets')->with('success', 'Pesanan dibatalkan dan kuota tiket telah dikembalikan.');
        }

        return redirect()->to('/my-tickets')->with('error', 'Pesanan tidak dapat dibatalkan.');
    }

    // Helper: Lepas stok reserved_qty jika Expired / Cancelled
    private function releaseExpiredBooking(array $booking, string $newStatus = 'Expired')
    {
        $db          = \Config\Database::connect();
        $ticketModel = new TicketCategoryModel();

        $db->transStart();
        $db->table('bookings')->where('id', $booking['id'])->update(['status' => $newStatus]);
        $db->table('payments')->where('booking_id', $booking['id'])->update(['payment_status' => $newStatus]);

        $ticket = $ticketModel->find($booking['ticket_category_id']);
        if ($ticket) {
            $ticketModel->update($ticket['id'], [
                'reserved_qty' => max(0, $ticket['reserved_qty'] - $booking['quantity'])
            ]);
        }
        $db->transComplete();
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