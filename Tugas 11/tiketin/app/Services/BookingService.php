<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use Config\Database;

class BookingService
{
    /**
     * Membatalkan booking Pending yang telah melewati batas waktu expired_at (15 menit)
     * dan mengembalikan reserved_qty secara atomik ke stok tersedia (PRD 4.4 FR-034 & 8.4)
     */
    public function expireOverdueBookings(): int
    {
        $db  = Database::connect();
        $now = date('Y-m-d H:i:s');

        $overdue = $db->table('bookings')
            ->where('status', 'Pending')
            ->where('expired_at <', $now)
            ->get()
            ->getResultArray();

        $expiredCount = 0;

        foreach ($overdue as $booking) {
            $db->transBegin();
            try {
                $locked = $db->query('SELECT * FROM bookings WHERE id = ? FOR UPDATE', [$booking['id']])->getRowArray();
                if ($locked && $locked['status'] === 'Pending') {
                    $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
                    foreach ($items as $item) {
                        $db->query(
                            'UPDATE ticket_categories SET reserved_qty = GREATEST(0, reserved_qty - ?) WHERE id = ?',
                            [(int) $item['quantity'], (int) $item['ticket_category_id']]
                        );
                    }

                    $db->table('bookings')->where('id', $booking['id'])->update([
                        'status'     => 'Expired',
                        'updated_at' => $now,
                    ]);

                    $db->table('payments')
                        ->where('booking_id', $booking['id'])
                        ->where('payment_status', 'Pending')
                        ->update([
                            'payment_status' => 'Expired',
                            'updated_at'     => $now,
                        ]);

                    $expiredCount++;
                }
                $db->transCommit();
            } catch (\Throwable $e) {
                $db->transRollback();
            }
        }

        return $expiredCount;
    }

    /**
     * Membuat transaksi Booking baru dengan Database Transaction & Row Locking (PRD 8.3, 8.4, 11.1)
     */
    public function createBooking(int $userId, int $eventId, array $quantities, array $customerInfo, string $paymentMethod = 'QRIS'): array
    {
        $this->expireOverdueBookings();

        $db = Database::connect();
        $selectedItems = [];
        foreach ($quantities as $ticketCatId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0) {
                $selectedItems[(int) $ticketCatId] = $qty;
            }
        }

        if (empty($selectedItems)) {
            return ['success' => false, 'message' => 'Pilih minimal 1 kategori tiket untuk melanjutkan pemesanan.'];
        }

        $db->transBegin();

        try {
            $event = $db->table('events')
                ->where('id', $eventId)
                ->where('status', 'published')
                ->where('deleted_at IS NULL')
                ->get()
                ->getRowArray();

            if (! $event) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Acara tidak ditemukan atau belum dipublikasikan.'];
            }

            $subtotal  = 0.0;
            $validRows = [];
            $now       = date('Y-m-d H:i:s');

            foreach ($selectedItems as $catId => $qty) {
                // Row-level lock FOR UPDATE mencegah overselling saat trafik tinggi
                $ticketCat = $db->query(
                    'SELECT * FROM ticket_categories WHERE id = ? AND event_id = ? AND deleted_at IS NULL FOR UPDATE',
                    [$catId, $eventId]
                )->getRowArray();

                if (! $ticketCat || $ticketCat['status'] !== 'active') {
                    $db->transRollback();
                    return ['success' => false, 'message' => 'Kategori tiket tidak aktif atau tidak valid.'];
                }

                if ($qty > (int) $ticketCat['max_per_order']) {
                    $db->transRollback();
                    return ['success' => false, 'message' => "Maksimal pembelian untuk {$ticketCat['ticket_name']} adalah {$ticketCat['max_per_order']} tiket per transaksi."];
                }

                // Rumus stok resmi PRD 8.4: Available = Quota - Reserved Qty - Sold Qty
                $available = (int) $ticketCat['quota'] - (int) $ticketCat['reserved_qty'] - (int) $ticketCat['sold_qty'];
                if ($qty > $available) {
                    $db->transRollback();
                    return ['success' => false, 'message' => "Stok tiket {$ticketCat['ticket_name']} tidak mencukupi (Tersisa: {$available} tiket)."];
                }

                // Reservasi stok secara atomik
                $db->query(
                    'UPDATE ticket_categories SET reserved_qty = reserved_qty + ?, updated_at = ? WHERE id = ?',
                    [$qty, $now, $catId]
                );

                $unitPrice    = (float) $ticketCat['price'];
                $lineSubtotal = $unitPrice * $qty;
                $subtotal    += $lineSubtotal;

                $validRows[] = [
                    'ticket_category_id' => $catId,
                    'quantity'           => $qty,
                    'unit_price'         => $unitPrice,
                    'subtotal'           => $lineSubtotal,
                ];
            }

            // Rumus harga resmi PRD 11.1: Total = (Harga x Quantity) + Admin Fee - Discount
            $adminFee    = (float) env('tiketin.adminFee', 5000);
            $discount    = 0.0;
            $totalAmount = $subtotal + $adminFee - $discount;

            $expiryMinutes = (int) env('tiketin.bookingExpiryMinutes', 15);
            $expiredAt     = date('Y-m-d H:i:s', strtotime("+{$expiryMinutes} minutes"));
            $bookingCode   = 'TKT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            $db->table('bookings')->insert([
                'booking_code'   => $bookingCode,
                'user_id'        => $userId,
                'event_id'       => $eventId,
                'customer_name'  => trim($customerInfo['name']),
                'customer_email' => trim($customerInfo['email']),
                'customer_phone' => trim($customerInfo['phone'] ?? ''),
                'booking_date'   => $now,
                'subtotal'       => $subtotal,
                'admin_fee'      => $adminFee,
                'discount'       => $discount,
                'total_amount'   => $totalAmount,
                'status'         => 'Pending',
                'expired_at'     => $expiredAt,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);

            $bookingId = (int) $db->insertID();

            foreach ($validRows as $row) {
                $db->table('booking_items')->insert([
                    'booking_id'         => $bookingId,
                    'ticket_category_id' => $row['ticket_category_id'],
                    'quantity'           => $row['quantity'],
                    'unit_price'         => $row['unit_price'],
                    'subtotal'           => $row['subtotal'],
                    'created_at'         => $now,
                ]);
            }

            $allowedMethods = ['QRIS', 'Virtual Account', 'E-Wallet', 'Transfer Bank', 'Manual Confirmation'];
            $method = in_array($paymentMethod, $allowedMethods, true) ? $paymentMethod : 'QRIS';
            $payRef = 'PAY-' . strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $method), 0, 4)) . '-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

            $db->table('payments')->insert([
                'booking_id'        => $bookingId,
                'payment_reference' => $payRef,
                'payment_method'    => $method,
                'amount'            => $totalAmount,
                'payment_status'    => 'Pending',
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            (new ActivityLogModel())->record(
                $userId,
                'CREATE_BOOKING',
                "Membuat booking {$bookingCode} senilai Rp" . number_format($totalAmount, 0, ',', '.') . " untuk acara {$event['event_name']}."
            );

            $db->transCommit();

            return [
                'success'      => true,
                'booking_id'   => $bookingId,
                'booking_code' => $bookingCode,
                'message'      => "Booking {$bookingCode} berhasil dibuat! Silakan selesaikan pembayaran sebelum {$expiredAt}.",
            ];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => 'Gagal memproses booking: ' . $e->getMessage()];
        }
    }

    /**
     * Membatalkan booking Pending dan mengembalikan stok reserved_qty (PRD 8.4 & 11.2)
     */
    public function cancelBooking(string $bookingCode, int $actorUserId, bool $isAdminOrOrganizer = false): array
    {
        $db  = Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->transBegin();
        try {
            $booking = $db->query('SELECT * FROM bookings WHERE booking_code = ? FOR UPDATE', [$bookingCode])->getRowArray();
            if (! $booking) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Booking tidak ditemukan.'];
            }

            if (! $isAdminOrOrganizer && (int) $booking['user_id'] !== $actorUserId) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Anda tidak berhak membatalkan booking ini.'];
            }

            if ($booking['status'] !== 'Pending') {
                $db->transRollback();
                return ['success' => false, 'message' => 'Hanya booking berstatus Pending yang dapat dibatalkan.'];
            }

            $items = $db->table('booking_items')->where('booking_id', $booking['id'])->get()->getResultArray();
            foreach ($items as $item) {
                $db->query(
                    'UPDATE ticket_categories SET reserved_qty = GREATEST(0, reserved_qty - ?) WHERE id = ?',
                    [(int) $item['quantity'], (int) $item['ticket_category_id']]
                );
            }

            $db->table('bookings')->where('id', $booking['id'])->update([
                'status'     => 'Cancelled',
                'updated_at' => $now,
            ]);

            $db->table('payments')->where('booking_id', $booking['id'])->update([
                'payment_status' => 'Failed',
                'updated_at'     => $now,
            ]);

            (new ActivityLogModel())->record($actorUserId, 'CANCEL_BOOKING', "Membatalkan booking {$bookingCode} dan melepas reservasi stok.");

            $db->transCommit();
            return ['success' => true, 'message' => "Booking {$bookingCode} berhasil dibatalkan dan kuota dikembalikan."];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => 'Gagal membatalkan booking: ' . $e->getMessage()];
        }
    }
}
