<?php

declare(strict_types=1);

namespace App\Support;

use App\Services\HrmsPortalClient;
use RuntimeException;

class PortalUnread
{
    public static function count(): int
    {
        $employeeId = (int) session('employee_id');
        if ($employeeId < 1) {
            return 0;
        }

        $unreadAt = session('nav_unread_at');
        if ($unreadAt && now()->diffInSeconds($unreadAt) <= 60) {
            return (int) session('nav_unread', 0);
        }

        try {
            $payload = app(HrmsPortalClient::class)->get('employee/'.$employeeId.'/notifications', [
                'month' => now()->format('Y-m'),
            ]);
            $unread = (int) ($payload['unread'] ?? 0);
        } catch (RuntimeException) {
            $unread = (int) session('nav_unread', 0);
        }

        session([
            'nav_unread' => $unread,
            'nav_unread_at' => now(),
        ]);

        return $unread;
    }
}
