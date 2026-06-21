<?php

namespace App\Models;

use CodeIgniter\Model;

class PermissionModel extends Model
{
    protected $table = 'role_dataset_permissions';
    protected $allowedFields = ['role_id', 'dataset_id', 'can_create', 'can_read', 'can_update', 'can_delete'];

    public function getRolePermissions(int $roleId): array
    {
        return $this->where('role_id', $roleId)->findAll();
    }

    public function checkPermission(int $roleId, string $datasetSlug, string $action): bool
    {
        return $this->select('role_dataset_permissions.*')
            ->join('datasets', 'datasets.id = role_dataset_permissions.dataset_id')
            ->where('role_dataset_permissions.role_id', $roleId)
            ->where('datasets.slug', $datasetSlug)
            ->first()['can_' . $action] ?? false;
    }
}
