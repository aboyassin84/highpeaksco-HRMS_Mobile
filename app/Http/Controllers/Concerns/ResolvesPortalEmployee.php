<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Services\HrmsPortalClient;
use Illuminate\Support\Facades\Session;
use RuntimeException;

trait ResolvesPortalEmployee
{
    protected function currentEmployee(): mixed
    {
        $employeeId = (int) Session::get('employee_id');
        if ($employeeId < 1) {
            return redirect()->route('employee.login');
        }

        try {
            $employee = $this->fetchEmployee($employeeId);
        } catch (RuntimeException $e) {
            Session::flush();

            return redirect()->route('employee.login')->withErrors(['error' => $e->getMessage()]);
        }

        if (! $employee) {
            Session::flush();

            return redirect()->route('employee.login')->withErrors(['error' => 'الموظف غير موجود']);
        }

        return $employee;
    }

    protected function fetchEmployee(int $employeeId, bool $fresh = false): ?object
    {
        if (! $fresh) {
            $cached = Session::get('portal_employee');
            $cachedAt = Session::get('portal_employee_at');
            if (
                is_array($cached)
                && (int) ($cached['id'] ?? 0) === $employeeId
                && $cachedAt
                && now()->diffInSeconds($cachedAt) <= 180
            ) {
                return (object) $cached;
            }
        }

        $payload = app(HrmsPortalClient::class)->get('employee/'.$employeeId);
        $data = $payload['data'] ?? null;
        if (! is_array($data)) {
            Session::forget(['portal_employee', 'portal_employee_at']);

            return null;
        }

        Session::put('portal_employee', $data);
        Session::put('portal_employee_at', now());

        return (object) $data;
    }

    protected function hrms(): HrmsPortalClient
    {
        return app(HrmsPortalClient::class);
    }
}
