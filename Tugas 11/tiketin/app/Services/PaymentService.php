<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use Config\Database;

class PaymentService
{
    private TicketService $ticketService;

    public function __construct()
    {
        $this->ticketService = new TicketService();
    }

    /**
     * Verifikasi HMAC-SHA256 signature untuk webhook payment gateway (PRD 11.5)
     */
    public function verifyWebhookSignature(string $payloadJson, string $providedSignature): bool
    {
        $secret   = (string) env('tiketin.webhookSecret', 'tiketin_webhook_secret_2026');
        $expected = hash_hmac('sha256', $payloadJson, $secret);
        return hash_equals($expected, $providedSignature);
    }

    /**
     * Memvalidasi & menyelesaikan pembayaran secara atomik + Idempotency + Penerbitan E-Ticket (PRD 4.5, 8.4, 11.5)
     */
    public function markBookingPaid(
        string $bookingCode,
        ?string $paymentMethod = null,
        ?int $actorUserId = null,
        ?string $gatewayEventId = null,
        ?string $rawPayload = null,
        ?string $proofFile = null
    ): array {
        $db  = Database::connect();
        $now = date('Y-m-d H:i:s');

        // Cek idempotency key apabila berasal dari callback gateway (PRD 11.5)
        if ($gatewayEventId !== null && $gatewayEventId !== '') {
            $alreadyProcessed = $db->table('payment_logs')
                ->where('gateway_event_id', $gatewayEventId)
                ->countAllResults();

            if ($alreadyProcessed > 0) {
                return [
                    'success'    => true,
                    'idempotent' => true,
                    'message'    => 'Callback idempotent: Event pembayaran sudah pernah diproses sebelumnya.',
                ];
            }
        }

        $db->transBegin();

        try {
            $booking = $db->query('SELECT * FROM bookings WHERE booking_code = ? FOR UPDATE', [$bookingCode])->getRowArray();
            if (! $booking) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Data booking tidak ditemukan.'];
            }

            if ($booking['status'] === 'Paid') {
                $db->transCommit();
                return ['success' => true, 'idempotent' => true, 'message' => 'Pembayaran booking ini sudah berstatus Paid.'];
            }

            if ($booking['status'] !== 'Pending') {
                $db->transRollback();
                return ['success' => false, 'message' => 'Transisi pembayaran ditolak karena status booking saat ini adalah ' . $booking['status'] . '.'];
            }

            // Cek batas waktu pembayaran
            if (strtotime($booking['expired_at']) < time()) {
                $db->transRollback();
                (new BookingService())->expireOverdueBookings();
                return ['success' => false, 'message' => 'Batas waktu pembayaran booking telah kedaluwarsa (Expired).'];
            }

            $payment = $db->table('payments')
                ->where('booking_id', $booking['id'])
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            // Pindahkan stok dari reserved_qty menjadi sold_qty secara atomik (PRD 8.4)
            $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
            foreach ($items as $item) {
                $qty = (int) $item['quantity'];
                $db->query(
                    'UPDATE ticket_categories SET reserved_qty = GREATEST(0, reserved_qty - ?), sold_qty = sold_qty + ?, updated_at = ? WHERE id = ?',
                    [$qty, $qty, $now, (int) $item['ticket_category_id']]
                );
            }

            // Update status booking menjadi Paid
            $db->table('bookings')->where('id', $booking['id'])->update([
                'status'     => 'Paid',
                'updated_at' => $now,
            ]);

            $updatePayment = [
                'payment_status' => 'Paid',
                'paid_at'        => $now,
                'updated_at'     => $now,
            ];
            if ($paymentMethod !== null && $paymentMethod !== '') {
                $updatePayment['payment_method'] = $paymentMethod;
            }
            if ($proofFile !== null) {
                $updatePayment['payment_proof'] = $proofFile;
            }

            if ($payment) {
                $paymentId = (int) $payment['id'];
                $db->table('payments')->where('id', $paymentId)->update($updatePayment);
            } else {
                $updatePayment['booking_id']        = $booking['id'];
                $updatePayment['payment_reference'] = 'PAY-AUTO-' . date('YmdHis');
                $updatePayment['payment_method']    = $paymentMethod ?? 'QRIS';
                $updatePayment['amount']            = $booking['total_amount'];
                $updatePayment['created_at']        = $now;
                $db->table('payments')->insert($updatePayment);
                $paymentId = (int) $db->insertID();
            }

            // Catat log callback / verifikasi di payment_logs (PRD 11.5)
            $evtId = $gatewayEventId ?: ('GW-SIM-' . strtoupper(bin2hex(random_bytes(5))));
            $payloadStr = $rawPayload ?: json_encode([
                'booking_code' => $bookingCode,
                'amount'       => (float) $booking['total_amount'],
                'status'       => 'Paid',
                'verified_at'  => $now,
            ]);

            $db->table('payment_logs')->insert([
                'payment_id'       => $paymentId,
                'gateway_event_id' => $evtId,
                'payload'          => $payloadStr,
                'signature_valid'  => 1,
                'processed_at'     => $now,
            ]);

            $db->transCommit();

            // Terbitkan E-Ticket & QR Token unik begitu transaksi commit sukses (PRD 4.6)
            $ticketsIssued = $this->ticketService->issueTicketsForBooking((int) $booking['id']);

            (new ActivityLogModel())->record(
                $actorUserId ?? (int) $booking['user_id'],
                'PAYMENT_PAID',
                "Pembayaran booking {$bookingCode} berhasil diverifikasi; {$ticketsIssued} E-Ticket diterbitkan."
            );

            return [
                'success'        => true,
                'tickets_issued' => $ticketsIssued,
                'message'        => "Pembayaran berhasil diverifikasi! {$ticketsIssued} E-Ticket lengkap dengan QR Code telah diterbitkan.",
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => 'Gagal memverifikasi pembayaran: ' . $e->getMessage()];
        }
    }
}
