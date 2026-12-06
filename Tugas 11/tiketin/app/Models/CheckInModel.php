<?php

namespace App\Models;

use CodeIgniter\Model;

class CheckInModel extends Model
{
    protected $table         = 'check_ins';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['e_ticket_id', 'officer_id', 'checkin_time', 'status', 'notes'];

    public function getRecentCheckIns(?int $eventId = null, ?int $organizerId = null, int $limit = 30): array
    {
        $builder = $this->db->table('check_ins ci')
            ->select('ci.*, et.ticket_code, et.attendee_name, et.attendee_email, tc.ticket_name,
                      e.event_name, b.booking_code, u.name as officer_name')
            ->join('e_tickets et', 'et.id = ci.e_ticket_id', 'inner')
            ->join('booking_items bi', 'bi.id = et.booking_item_id', 'inner')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id', 'inner')
            ->join('bookings b', 'b.id = bi.booking_id', 'inner')
            ->join('events e', 'e.id = b.event_id', 'inner')
            ->join('users u', 'u.id = ci.officer_id', 'left');

        if ($eventId !== null) {
            $builder->where('e.id', $eventId);
        }
        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        return $builder->orderBy('ci.id', 'DESC')->limit($limit)->get()->getResultArray();
    }
}
