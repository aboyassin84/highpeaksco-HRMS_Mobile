<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class AttendanceController extends Controller
{
    use ResolvesPortalEmployee;

    public function index(): View|RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        $monthsData = [];
        try {
            $payload = $this->hrms()->get('employee/'.(int) $employee->id.'/attendance');
            foreach ($payload['data'] ?? [] as $month) {
                $month = (array) $month;
                $month['attendances'] = collect($month['days'] ?? []);
                unset($month['days']);
                $monthsData[] = $month;
            }
        } catch (RuntimeException) {
            $monthsData = [];
        }

        return view('employee.attendance', compact('employee', 'monthsData'));
    }
}
