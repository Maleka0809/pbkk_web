<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $allowedFields  = [
        'role_id', 'name', 'email', 'password', 'phone', 'status', 'reset_token'
    ];

    public function findByEmailWithRole(string $email): ?array
    {
        return $this->select('users.*, roles.role_name, roles.display_name as role_label')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.email', strtolower(trim($email)))
            ->where('users.deleted_at', null)
            ->first();
    }

    public function getUsersWithRole(?string $keyword = null, ?string $role = null): array
    {
        $builder = $this->select('users.*, roles.role_name, roles.display_name as role_label')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.deleted_at', null);

        if (! empty($keyword)) {
            $builder->groupStart()
                ->like('users.name', $keyword)
                ->orLike('users.email', $keyword)
                ->groupEnd();
        }

        if (! empty($role)) {
            $builder->where('roles.role_name', $role);
        }

        return $builder->orderBy('users.id', 'ASC')->findAll();
    }
}
