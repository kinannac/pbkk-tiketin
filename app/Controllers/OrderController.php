<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\OrderModel;

class OrderController extends BaseController
{
    public function detail($id)
    {
        $eventModel = new EventModel();
        $event = $eventModel->find($id);

        if (!$event) {
            return redirect()->to('/')->with('error', 'Event tidak ditemukan.');
        }

        return view('order/detail', ['event' => $event]);
    }

    public function book()
    {
        $eventModel = new EventModel();
        $orderModel = new OrderModel();

        $eventId  = $this->request->getPost('event_id');
        $quantity = (int) $this->request->getPost('quantity');
        $event    = $eventModel->find($eventId);

        if (!$event || $quantity < 1) {
            return redirect()->back()->with('error', 'Jumlah tiket tidak valid.');
        }

        if ($event['quota'] < $quantity) {
            return redirect()->back()->with('error', 'Maaf, kuota tiket tidak mencukupi.');
        }

        $totalPrice = $event['price'] * $quantity;
        $orderCode  = 'TKT-' . strtoupper(uniqid());

        // Simpan pesanan
        $orderModel->save([
            'order_code'  => $orderCode,
            'user_id'     => session()->get('user_id'),
            'event_id'    => $eventId,
            'quantity'    => $quantity,
            'total_price' => $totalPrice,
            'status'      => 'paid',
        ]);

        // Kurangi kuota tiket
        $eventModel->update($eventId, [
            'quota' => $event['quota'] - $quantity
        ]);

        return redirect()->to('/my-tickets')->with('success', 'Tiket berhasil dipesan! Kode Booking: ' . $orderCode);
    }

    public function myTickets()
    {
        $orderModel = new OrderModel();
        $userId = session()->get('user_id');
        $data['orders'] = $orderModel->getOrdersWithDetails($userId);

        return view('order/my_tickets', $data);
    }
}