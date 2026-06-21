<?php

namespace App\Traits;

use App\Models\AuditLogModel;

trait AuditTrait
{
    protected function audit(string $action, ?string $dataset = null, ?int $recordId = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        AuditLogModel::log($action, $dataset, $recordId, $oldValues, $newValues);
    }
}
