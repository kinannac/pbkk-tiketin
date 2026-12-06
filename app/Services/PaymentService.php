<?php

namespace App\Services;

use App\Models\PaymentLogModel;
use Config\Database;
use RuntimeException;

class PaymentService
{
    /**
     * Memproses callback payment gateway dengan idempotency & transisi stok atomik
     */
    public function handleWebhook(array $payload, bool $signatureValid): array
    {
        $db = Database::connect();
        $logModel = new PaymentLogModel();

        $gatewayEventId = $payload['event_id'] ?? ('EVT-' . uniqid());
        $reference = $payload['payment_reference'] ?? '';
        $status = $payload['status'] ?? 'Failed';

        // Cek idempotency log
        $existingLog = $logModel->where('gateway_event_id', $gatewayEventId)->first();
        if ($existingLog) {
            return ['status' => 'ignored', 'message' => 'Duplicate webhook event'];
        }

        $payment = $db->table('payments')->where('payment_reference', $reference)->get()->getRowArray();

        $logModel->insert([
            'payment_id'      => $payment['id'] ?? null,
            'gateway_event_id'=> $gatewayEventId,
            'payload'         => json_encode($payload),
            'signature_valid' => $signatureValid ? 1 : 0,
            'processed_at'    => date('Y-m-d H:i:s'),
        ]);

        if (! $signatureValid || ! $payment) {
            throw new RuntimeException('Signature tidak valid atau referensi pembayaran tidak ditemukan.');
        }

        if ($payment['payment_status'] === 'Paid') {
            return ['status' => 'ok', 'message' => 'Already paid'];
        }

        if ($status === 'Paid') {
            $db->transException(true)->transStart();

            $db->table('payments')->where('id', $payment['id'])->update([
                'payment_status' => 'Paid',
                'paid_at'        => date('Y-m-d H:i:s'),
            ]);

            $db->table('bookings')->where('id', $payment['booking_id'])->update([
                'status' => 'Paid',
            ]);

            // Pindahkan stok dari reserved_qty -> sold_qty
            $items = $db->table('booking_items')->where('booking_id', $payment['booking_id'])->get()->getResultArray();
            foreach ($items as $item) {
                $qty = (int) $item['quantity'];
                $db->table('ticket_categories')
                    ->where('id', $item['ticket_category_id'])
                    ->set('reserved_qty', 'GREATEST(0, reserved_qty - ' . $qty . ')', false)
                    ->set('sold_qty', 'sold_qty + ' . $qty, false)
                    ->update();
            }

            // Terbitkan E-Tickets
            $ticketService = new TicketService();
            $ticketService->issueTicketsForBooking((int) $payment['booking_id']);

            $db->transComplete();
        }

        return ['status' => 'processed', 'payment_status' => $status];
    }
}
