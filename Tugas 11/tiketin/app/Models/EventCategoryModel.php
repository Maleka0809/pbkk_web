<?php

namespace App\Models;

use CodeIgniter\Model;

class EventCategoryModel extends Model
{
    protected $table          = 'event_categories';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = ['category_name', 'slug', 'icon', 'description'];

    public function getCategoriesWithCount(): array
    {
        return $this->db->table('event_categories ec')
            ->select('ec.*, COUNT(e.id) as event_count')
            ->join('events e', 'e.category_id = ec.id AND e.deleted_at IS NULL AND e.status = "published"', 'left')
            ->where('ec.deleted_at IS NULL')
            ->groupBy('ec.id')
            ->orderBy('ec.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
