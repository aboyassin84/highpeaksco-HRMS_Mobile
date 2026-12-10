<?php

declare(strict_types=1);

namespace App\Support;

use App\Services\HrmsPortalClient;
use RuntimeException;

class EmployeeCustody
{
    public static function hasAny(int $employeeId): bool
    {
        return self::items($employeeId) !== [];
    }

    /** @return array<int, array{key: string, kind: string, label: string}> */
    public static function items(int $employeeId): array
    {
        try {
            $payload = app(HrmsPortalClient::class)->get('employee/'.$employeeId.'/custody');
            $items = $payload['data']['items'] ?? [];

            return is_array($items) ? $items : [];
        } catch (RuntimeException) {
            return [];
        }
    }

    public static function requestsReady(): bool
    {
        return true;
    }
}
