<?php

namespace App\Models;

use CodeIgniter\Model;

class EventOfficerModel extends Model
{
    protected $table         = 'event_officers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['event_id', 'officer_id', 'assigned_at'];

    public function getAssignedEvents(int $officerId): array
    {
        return $this->db->table('event_officers eo')
            ->select('e.*, ec.category_name, eo.assigned_at')
            ->join('events e', 'e.id = eo.event_id', 'inner')
            ->join('event_categories ec', 'ec.id = e.category_id', 'left')
            ->where('eo.officer_id', $officerId)
            ->where('e.deleted_at IS NULL')
            ->orderBy('e.event_date', 'ASC')
            ->get()
            ->getResultArray();
    }
}
