<?php

namespace App\Models;

use CodeIgniter\Model;

class ETicketModel extends Model
{
    protected $table         = 'e_tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_item_id', 'ticket_code', 'attendee_name', 'attendee_email',
        'qr_token', 'status', 'issued_at'
    ];

    public function getTicketsByUser(int $userId): array
    {
        return $this->db->table('e_tickets et')
            ->select('et.*, tc.ticket_name, bi.unit_price, b.booking_code, b.status as booking_status,
                      e.event_name, e.slug as event_slug, e.event_date, e.start_time, e.end_time, e.venue, e.address, e.poster,
                      ci.checkin_time')
            ->join('booking_items bi', 'bi.id = et.booking_item_id', 'inner')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id', 'inner')
            ->join('bookings b', 'b.id = bi.booking_id', 'inner')
            ->join('events e', 'e.id = b.event_id', 'inner')
            ->join('check_ins ci', 'ci.e_ticket_id = et.id AND ci.status = "success"', 'left')
            ->where('b.user_id', $userId)
            ->orderBy('et.id', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function getTicketFullDetail(string $ticketCode): ?array
    {
        return $this->db->table('e_tickets et')
            ->select('et.*, tc.ticket_name, bi.unit_price, b.id as booking_id, b.user_id, b.booking_code, b.status as booking_status,
                      e.id as event_id, e.organizer_id, e.event_name, e.event_date, e.start_time, e.end_time, e.venue, e.address, e.poster,
                      ci.checkin_time')
            ->join('booking_items bi', 'bi.id = et.booking_item_id', 'inner')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id', 'inner')
            ->join('bookings b', 'b.id = bi.booking_id', 'inner')
            ->join('events e', 'e.id = b.event_id', 'inner')
            ->join('check_ins ci', 'ci.e_ticket_id = et.id AND ci.status = "success"', 'left')
            ->where('et.ticket_code', $ticketCode)
            ->get()
            ->getRowArray();
    }

    public function getTicketByTokenOrCode(string $input): ?array
    {
        $clean = trim($input);
        return $this->db->table('e_tickets et')
            ->select('et.*, tc.ticket_name, b.booking_code, b.status as booking_status,
                      e.id as event_id, e.organizer_id, e.event_name, e.event_date, e.start_time, e.venue,
                      ci.checkin_time, u.name as checked_by_name')
            ->join('booking_items bi', 'bi.id = et.booking_item_id', 'inner')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id', 'inner')
            ->join('bookings b', 'b.id = bi.booking_id', 'inner')
            ->join('events e', 'e.id = b.event_id', 'inner')
            ->join('check_ins ci', 'ci.e_ticket_id = et.id AND ci.status = "success"', 'left')
            ->join('users u', 'u.id = ci.officer_id', 'left')
            ->groupStart()
                ->where('et.qr_token', $clean)
                ->orWhere('et.ticket_code', $clean)
            ->groupEnd()
            ->get()
            ->getRowArray();
    }

    public function getAllTicketsForManagement(?int $organizerId = null, ?int $eventId = null): array
    {
        $builder = $this->db->table('e_tickets et')
            ->select('et.*, tc.ticket_name, b.booking_code, e.event_name, e.event_date, ci.checkin_time, u.name as officer_name')
            ->join('booking_items bi', 'bi.id = et.booking_item_id', 'inner')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id', 'inner')
            ->join('bookings b', 'b.id = bi.booking_id', 'inner')
            ->join('events e', 'e.id = b.event_id', 'inner')
            ->join('check_ins ci', 'ci.e_ticket_id = et.id AND ci.status = "success"', 'left')
            ->join('users u', 'u.id = ci.officer_id', 'left');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }
        if ($eventId !== null) {
            $builder->where('e.id', $eventId);
        }

        return $builder->orderBy('et.id', 'DESC')->get()->getResultArray();
    }
}
