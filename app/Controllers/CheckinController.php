<?php

namespace App\Controllers;

class CheckinController extends BaseController
{
    private function authorizeOfficer()
    {
        $role = session()->get('role_name');
        return in_array($role, ['ticket_officer', 'event_organizer', 'super_admin']);
    }

    public function index()
    {
        if (!$this->authorizeOfficer()) {
            return redirect()->to('/')->with('error', 'Akses ditolak. Halaman ini khusus Petugas Check-in.');
        }

        $db = \Config\Database::connect();

        // Ambil 15 riwayat check-in terbaru
        $recentCheckins = $db->table('check_ins ci')
            ->select('ci.*, et.ticket_code, et.attendee_name, tc.ticket_name, e.event_name, u.name as officer_name')
            ->join('e_tickets et', 'et.id = ci.e_ticket_id')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('users u', 'u.id = ci.officer_id', 'left')
            ->orderBy('ci.checkin_time', 'DESC')
            ->limit(15)
            ->get()
            ->getResultArray();

        return view('officer/checkin', ['recentCheckins' => $recentCheckins]);
    }

    public function validateTicket()
    {
        if (!$this->authorizeOfficer()) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $db    = \Config\Database::connect();
        $input = trim((string) $this->request->getPost('ticket_code'));

        if ($input === '') {
            return redirect()->back()->with('error', 'Masukkan Kode Tiket atau scan QR Token terlebih dahulu.');
        }

        // Cari berdasarkan ticket_code ATAU qr_token
        $ticket = $db->table('e_tickets et')
            ->select('et.*, b.status as booking_status, b.booking_code, e.event_name, tc.ticket_name')
            ->join('booking_items bi', 'bi.id = et.booking_item_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->groupStart()
                ->where('et.ticket_code', $input)
                ->orWhere('et.qr_token', $input)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$ticket) {
            return redirect()->back()->with('error', 'TIDAK VALID: Tiket dengan kode "' . esc($input) . '" tidak ditemukan.');
        }

        if ($ticket['booking_status'] !== 'Paid') {
            return redirect()->back()->with('error', 'DITOLAK: Pembayaran untuk tiket ini belum lunas (' . $ticket['booking_status'] . ').');
        }

        if ($ticket['status'] === 'Used') {
            return redirect()->back()->with('error', 'DITOLAK: Tiket ' . $ticket['ticket_code'] . ' SUDAH DIGUNAKAN sebelumnya!');
        }

        if ($ticket['status'] !== 'Valid') {
            return redirect()->back()->with('error', 'DITOLAK: Status tiket tidak aktif (' . $ticket['status'] . ').');
        }

        // Proses Check-in Atomik
        $db->transStart();

        $db->table('e_tickets')->where('id', $ticket['id'])->update([
            'status' => 'Used'
        ]);

        $db->table('check_ins')->insert([
            'e_ticket_id'  => $ticket['id'],
            'officer_id'   => session()->get('user_id'),
            'checkin_time' => date('Y-m-d H:i:s'),
            'status'       => 'Success',
        ]);

        $db->transComplete();

        return redirect()->to('/officer/checkin')->with(
            'success',
            'CHECK-IN BERHASIL! Peserta: ' . $ticket['attendee_name'] . ' | Acara: ' . $ticket['event_name'] . ' (' . $ticket['ticket_name'] . ')'
        );
    }
}