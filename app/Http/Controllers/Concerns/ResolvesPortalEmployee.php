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

    protected function fetchEmployee(int $employeeId): ?object
    {
        $payload = app(HrmsPortalClient::class)->get('employee/'.$employeeId);
        $data = $payload['data'] ?? null;
        if (! is_array($data)) {
            return null;
        }

        return (object) $data;
    }

    protected function hrms(): HrmsPortalClient
    {
        return app(HrmsPortalClient::class);
    }
}
