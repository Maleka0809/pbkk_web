<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code', 'user_id', 'event_id', 'customer_name', 'customer_email',
        'customer_phone', 'booking_date', 'subtotal', 'admin_fee', 'discount',
        'total_amount', 'status', 'expired_at'
    ];

    public function getBookingsWithDetails(?int $userId = null, ?int $organizerId = null, ?string $status = null): array
    {
        $builder = $this->db->table('bookings b')
            ->select('b.*, e.event_name, e.slug as event_slug, e.event_date, e.start_time, e.venue, e.poster,
                      u.name as account_name, p.payment_reference, p.payment_method, p.payment_status, p.paid_at,
                      COALESCE(SUM(bi.quantity), 0) as total_tickets')
            ->join('events e', 'e.id = b.event_id', 'left')
            ->join('users u', 'u.id = b.user_id', 'left')
            ->join('payments p', 'p.booking_id = b.id', 'left')
            ->join('booking_items bi', 'bi.booking_id = b.id', 'left');

        if ($userId !== null) {
            $builder->where('b.user_id', $userId);
        }

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        if (! empty($status)) {
            $builder->where('b.status', $status);
        }

        return $builder->groupBy('b.id')->orderBy('b.id', 'DESC')->get()->getResultArray();
    }

    public function getByCodeWithDetails(string $code): ?array
    {
        return $this->db->table('bookings b')
            ->select('b.*, e.event_name, e.slug as event_slug, e.event_date, e.start_time, e.end_time, e.venue, e.address, e.poster, e.organizer_id')
            ->join('events e', 'e.id = b.event_id', 'left')
            ->where('b.booking_code', $code)
            ->get()
            ->getRowArray();
    }
}
