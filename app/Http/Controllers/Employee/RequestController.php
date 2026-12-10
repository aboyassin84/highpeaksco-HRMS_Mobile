<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class RequestController extends Controller
{
    use ResolvesPortalEmployee;

    public function index(): View|RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        $requests = collect();
        try {
            $payload = $this->hrms()->get('employee/'.(int) $employee->id.'/requests');
            $requests = collect($payload['data'] ?? [])->map(fn ($row) => (object) $row);
        } catch (RuntimeException) {
            $requests = collect();
        }

        $currentMonthLabel = now()->translatedFormat('F Y');
        $previousMonthLabel = now()->subMonth()->translatedFormat('F Y');

        return view('employee.requests.index', compact(
            'employee',
            'requests',
            'currentMonthLabel',
            'previousMonthLabel'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        $payload = $request->only([
            'category', 'leave_type', 'start_date', 'end_date', 'request_time', 'reason',
        ]);

        try {
            $this->hrms()->post('employee/'.(int) $employee->id.'/requests', $payload);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('employee.requests.index')
            ->with('success', 'تم إرسال الطلب وهو قيد المراجعة.');
    }
}
