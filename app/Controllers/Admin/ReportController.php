<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ReportController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Filter opsional dari query string
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-d');
        $eventId   = $this->request->getGet('event_id') ?? '';

        // 1. Daftar Event untuk dropdown filter
        $events = $db->table('events')
            ->select('id, event_name')
            ->orderBy('event_date', 'DESC')
            ->get()
            ->getResultArray();

        // 2. KPI Utama (Transaksi Paid)
        $kpiBuilder = $db->table('bookings b')
            ->select('COUNT(b.id) as total_bookings, COALESCE(SUM(b.total_amount), 0) as total_revenue')
            ->where('b.status', 'Paid')
            ->where('DATE(b.booking_date) >=', $startDate)
            ->where('DATE(b.booking_date) <=', $endDate);

        if ($eventId !== '') {
            $kpiBuilder->where('b.event_id', $eventId);
        }
        $kpi = $kpiBuilder->get()->getRowArray();

        // 3. Statistik Kuota & Tiket Terjual
        $quotaBuilder = $db->table('ticket_categories tc')
            ->select('COALESCE(SUM(tc.quota), 0) as total_quota, COALESCE(SUM(tc.sold_qty), 0) as total_sold');
        if ($eventId !== '') {
            $quotaBuilder->where('tc.event_id', $eventId);
        }
        $quotaStats = $quotaBuilder->get()->getRowArray();

        $occupancyRate = ($quotaStats['total_quota'] > 0)
            ? round(($quotaStats['total_sold'] / $quotaStats['total_quota']) * 100, 1)
            : 0;

        // 4. Data Grafik 1: Tren Pendapatan Harian
        $dailyBuilder = $db->table('bookings b')
            ->select('DATE(b.booking_date) as trx_date, SUM(b.total_amount) as daily_revenue, COUNT(b.id) as daily_count')
            ->where('b.status', 'Paid')
            ->where('DATE(b.booking_date) >=', $startDate)
            ->where('DATE(b.booking_date) <=', $endDate)
            ->groupBy('DATE(b.booking_date)')
            ->orderBy('trx_date', 'ASC');

        if ($eventId !== '') {
            $dailyBuilder->where('b.event_id', $eventId);
        }
        $dailyTrend = $dailyBuilder->get()->getResultArray();

        // 5. Data Grafik 2: Performa Penjualan per Event
        $eventPerf = $db->table('events e')
            ->select('e.event_name, COALESCE(SUM(tc.sold_qty), 0) as sold, COALESCE(SUM(tc.quota), 0) as quota')
            ->join('ticket_categories tc', 'tc.event_id = e.id', 'left')
            ->groupBy('e.id')
            ->orderBy('sold', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        return view('admin/analytics/index', [
            'events'        => $events,
            'startDate'     => $startDate,
            'endDate'       => $endDate,
            'eventId'       => $eventId,
            'kpi'           => $kpi,
            'quotaStats'    => $quotaStats,
            'occupancyRate' => $occupancyRate,
            'dailyTrend'    => $dailyTrend,
            'eventPerf'     => $eventPerf,
        ]);
    }

    public function exportPdf()
    {
        $db = \Config\Database::connect();

        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate   = $this->request->getGet('end_date') ?? date('Y-m-d');
        $eventId   = $this->request->getGet('event_id') ?? '';

        $builder = $db->table('bookings b')
            ->select('b.booking_code, b.booking_date, b.subtotal, b.admin_fee, b.total_amount, u.name as customer_name, u.email as customer_email, e.event_name, tc.ticket_name, bi.quantity, p.payment_method, p.paid_at')
            ->join('users u', 'u.id = b.user_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('booking_items bi', 'bi.booking_id = b.id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->join('payments p', 'p.booking_id = b.id', 'left')
            ->where('b.status', 'Paid')
            ->where('DATE(b.booking_date) >=', $startDate)
            ->where('DATE(b.booking_date) <=', $endDate)
            ->orderBy('b.booking_date', 'ASC');

        $selectedEventName = 'Semua Acara';
        if ($eventId !== '') {
            $builder->where('b.event_id', $eventId);
            $ev = $db->table('events')->where('id', $eventId)->get()->getRowArray();
            if ($ev) {
                $selectedEventName = $ev['event_name'];
            }
        }

        $transactions = $builder->get()->getResultArray();

        $totalRevenue = 0;
        $totalTickets = 0;
        foreach ($transactions as $trx) {
            $totalRevenue += (float) $trx['total_amount'];
            $totalTickets += (int) $trx['quantity'];
        }

        return view('admin/reports/pdf_template', [
            'transactions'      => $transactions,
            'startDate'         => $startDate,
            'endDate'           => $endDate,
            'selectedEventName' => $selectedEventName,
            'totalRevenue'      => $totalRevenue,
            'totalTickets'      => $totalTickets,
            'printedBy'         => session()->get('name') ?? 'Administrator',
            'printedAt'         => date('d M Y H:i'),
        ]);
    }
}