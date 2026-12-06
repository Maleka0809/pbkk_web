<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table          = 'events';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description',
        'poster', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'status'
    ];

    public function getPublishedEvents(?int $categoryId = null, ?string $keyword = null, string $sort = 'upcoming', ?int $limit = null): array
    {
        $builder = $this->db->table('events e')
            ->select('e.*, ec.category_name, ec.slug as category_slug, ec.icon as category_icon, u.name as organizer_name,
                      COALESCE(MIN(tc.price), 0) as min_price,
                      COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty), 0) as available_tickets,
                      COALESCE(SUM(tc.sold_qty), 0) as total_sold')
            ->join('event_categories ec', 'ec.id = e.category_id', 'left')
            ->join('users u', 'u.id = e.organizer_id', 'left')
            ->join('ticket_categories tc', 'tc.event_id = e.id AND tc.deleted_at IS NULL AND tc.status = "active"', 'left')
            ->where('e.deleted_at IS NULL')
            ->where('e.status', 'published');

        if (! empty($categoryId)) {
            $builder->where('e.category_id', $categoryId);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('e.event_name', $keyword)
                ->orLike('e.venue', $keyword)
                ->orLike('e.description', $keyword)
                ->groupEnd();
        }

        $builder->groupBy('e.id');

        switch ($sort) {
            case 'popular':
                $builder->orderBy('total_sold', 'DESC');
                break;
            case 'price_low':
                $builder->orderBy('min_price', 'ASC');
                break;
            case 'latest':
                $builder->orderBy('e.id', 'DESC');
                break;
            default:
                $builder->orderBy('e.event_date', 'ASC');
                break;
        }

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    public function getEventDetailBySlug(string $slug): ?array
    {
        return $this->db->table('events e')
            ->select('e.*, ec.category_name, ec.icon as category_icon, u.name as organizer_name, u.email as organizer_email')
            ->join('event_categories ec', 'ec.id = e.category_id', 'left')
            ->join('users u', 'u.id = e.organizer_id', 'left')
            ->where('e.slug', $slug)
            ->where('e.deleted_at IS NULL')
            ->get()
            ->getRowArray();
    }

    public function getEventsForManagement(?int $organizerId = null, ?string $keyword = null): array
    {
        $builder = $this->db->table('events e')
            ->select('e.*, ec.category_name, u.name as organizer_name,
                      COALESCE(SUM(tc.quota), 0) as total_quota,
                      COALESCE(SUM(tc.reserved_qty), 0) as total_reserved,
                      COALESCE(SUM(tc.sold_qty), 0) as total_sold')
            ->join('event_categories ec', 'ec.id = e.category_id', 'left')
            ->join('users u', 'u.id = e.organizer_id', 'left')
            ->join('ticket_categories tc', 'tc.event_id = e.id AND tc.deleted_at IS NULL', 'left')
            ->where('e.deleted_at IS NULL');

        if ($organizerId !== null) {
            $builder->where('e.organizer_id', $organizerId);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('e.event_name', $keyword)
                ->orLike('e.venue', $keyword)
                ->groupEnd();
        }

        return $builder->groupBy('e.id')->orderBy('e.event_date', 'ASC')->get()->getResultArray();
    }
}
