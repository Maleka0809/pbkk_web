<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id', 'payment_reference', 'payment_method', 'amount',
        'payment_proof', 'payment_status', 'paid_at'
    ];

    public function getPaymentsWithDetails(?int $organizerId = null): array
    {
        $builder = $this->db->table('payments p')
            ->select('p.*, b.booking_code, b.customer_name, b.customer_email, b.status as booking_status,
                      e.event_name, e.organizer_id')
            ->join('bookings b', 'b.id = p.booking_id', 'inner')
            ->join('events e', 'e.id = b.event_id', 'inner');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        return $builder->orderBy('p.id', 'DESC')->get()->getResultArray();
    }
}
