<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketCategoryModel extends Model
{
    protected $table          = 'ticket_categories';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'event_id', 'ticket_name', 'price', 'quota', 'reserved_qty', 'sold_qty',
        'max_per_order', 'sale_start', 'sale_end', 'status'
    ];

    public function getByEvent(int $eventId, bool $activeOnly = false): array
    {
        $builder = $this->where('event_id', $eventId)->where('deleted_at', null);
        if ($activeOnly) {
            $builder->where('status', 'active');
        }
        $rows = $builder->orderBy('price', 'ASC')->findAll();
        foreach ($rows as &$row) {
            $row['available_qty'] = max(0, (int) $row['quota'] - (int) $row['reserved_qty'] - (int) $row['sold_qty']);
        }
        return $rows;
    }

    public function getAllWithEvent(?int $organizerId = null): array
    {
        $builder = $this->db->table('ticket_categories tc')
            ->select('tc.*, e.event_name, e.event_date, (tc.quota - tc.reserved_qty - tc.sold_qty) as available_qty')
            ->join('events e', 'e.id = tc.event_id', 'inner')
            ->where('tc.deleted_at IS NULL')
            ->where('e.deleted_at IS NULL');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        return $builder->orderBy('e.event_date', 'ASC')->orderBy('tc.price', 'ASC')->get()->getResultArray();
    }
}
