<?php

namespace App\Services;

use App\Models\BookingItemModel;
use App\Models\BookingModel;
use App\Models\ETicketModel;

class TicketService
{
    private QRCodeService $qrService;

    public function __construct()
    {
        $this->qrService = new QRCodeService();
    }

    /**
     * Menerbitkan E-Ticket & QR Token unik secara idempoten untuk seluruh item pada booking Paid (PRD 4.6)
     */
    public function issueTicketsForBooking(int $bookingId): int
    {
        $bookingModel = new BookingModel();
        $itemModel    = new BookingItemModel();
        $eTicketModel = new ETicketModel();

        $booking = $bookingModel->find($bookingId);
        if (! $booking || $booking['status'] !== 'Paid') {
            return 0;
        }

        $items = $itemModel->where('booking_id', $bookingId)->findAll();
        $issuedCount = 0;

        foreach ($items as $item) {
            $existing = $eTicketModel->where('booking_item_id', $item['id'])->countAllResults();
            $needed   = max(0, (int) $item['quantity'] - $existing);

            for ($i = 1; $i <= $needed; $i++) {
                $seq = $existing + $i;
                $suffix = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
                $ticketCode = sprintf('ETK-%04d-%d%s', $bookingId, $seq, $suffix);

                $attendeeName = $booking['customer_name'];
                if ((int) $item['quantity'] > 1 && $seq > 1) {
                    $attendeeName .= ' (Peserta #' . $seq . ')';
                }

                $eTicketModel->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => $ticketCode,
                    'attendee_name'   => $attendeeName,
                    'attendee_email'  => $booking['customer_email'],
                    'qr_token'        => $this->qrService->generateSecureToken(),
                    'status'          => 'Valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                ]);

                $issuedCount++;
            }
        }

        return $issuedCount;
    }
}
