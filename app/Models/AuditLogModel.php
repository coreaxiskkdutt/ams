<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table = 'audit_logs';
    protected $allowedFields = ['user_id', 'role_slug', 'action', 'dataset', 'record_id', 'old_values', 'new_values', 'ip_address', 'user_agent'];
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';

    public static function log(string $action, ?string $dataset = null, ?int $recordId = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        $session = session();
        $user = $session->get('user');
        $request = service('request');

        $model = new self();
        $model->save([
            'user_id' => $user['id'] ?? null,
            'role_slug' => $user['role_slug'] ?? ($user['role'] ?? null),
            'action' => $action,
            'dataset' => $dataset,
            'record_id' => $recordId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent(),
        ]);
    }
}
