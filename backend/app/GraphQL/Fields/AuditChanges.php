<?php

namespace App\GraphQL\Fields;

use OwenIt\Auditing\Models\Audit;
use Illuminate\Support\Facades\Log;

final class AuditChanges
{
    /**@return list<array{field: string, old: ?string, new: ?string}> */
    public function __invoke(Audit $audit): array
    {
        Log::debug($audit);
        $changes = [];

        foreach ($audit->getModified() as $field => $values) {
            $changes[] = [
                'field' => $field,
                'old' => $this->stringify($values['old'] ?? null),
                'new' => $this->stringify($values['new'] ?? null),
            ];
        }

        return $changes;
    }

    private function stringify(mixed $value): ?string
    {
        return $value === null ? null : (is_scalar($value) ? (string) $value : json_encode($value));
    }
}
