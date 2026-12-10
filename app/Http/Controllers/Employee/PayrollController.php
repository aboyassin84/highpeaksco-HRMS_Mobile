<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use App\Support\MealAllowanceAmounts;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use RuntimeException;

class PayrollController extends Controller
{
    use ResolvesPortalEmployee;

    public function index(Request $request): View|RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        $availableMonths = $this->availableMonths((int) $employee->id);
        $selectedMonth = $request->get('month', $availableMonths->first()->month ?? null);

        $payrollData = null;
        $isApproved = false;
        if (is_string($selectedMonth) && $selectedMonth !== '') {
            [$payrollData, $isApproved] = $this->loadPayroll((int) $employee->id, $selectedMonth);
        }

        $totalApproved = $availableMonths->where('type', 'approved')->count();

        return view('employee.payrolls.index', compact(
            'employee',
            'availableMonths',
            'selectedMonth',
            'payrollData',
            'isApproved',
            'totalApproved',
        ));
    }

    public function getPayrollData(Request $request): JsonResponse
    {
        $employeeId = (int) session('employee_id');
        $month = $request->get('month');

        if ($employeeId < 1 || ! is_string($month) || $month === '') {
            return response()->json(['success' => false]);
        }

        [$payrollData, $isApproved] = $this->loadPayroll($employeeId, $month);

        if (! $payrollData) {
            return response()->json(['success' => false]);
        }

        $html = view('employee.payrolls.partials.card', compact('payrollData', 'isApproved'))->render();

        return response()->json([
            'success' => true,
            'is_approved' => $isApproved,
            'html' => $html,
        ]);
    }

    private function availableMonths(int $employeeId): Collection
    {
        try {
            $payload = $this->hrms()->get('employee/'.$employeeId.'/payroll/months');
        } catch (RuntimeException) {
            return collect();
        }

        return collect($payload['data'] ?? [])->map(function ($row) {
            $row = (array) $row;

            return (object) [
                'month' => $row['month'] ?? null,
                'type' => $row['type'] ?? 'preview',
            ];
        })->filter(fn ($row) => ! empty($row->month))->values();
    }

    /**
     * @return array{0: object|null, 1: bool}
     */
    private function loadPayroll(int $employeeId, string $month): array
    {
        try {
            $payload = $this->hrms()->get('employee/'.$employeeId.'/payroll', [
                'month' => $month,
            ]);
        } catch (RuntimeException) {
            return [null, false];
        }

        $data = $payload['data'] ?? null;
        if (! is_array($data)) {
            return [null, false];
        }

        $isApproved = (bool) ($payload['is_approved'] ?? ($data['source'] ?? '') === 'approved');
        $data['status_class'] = $isApproved ? 'success' : 'warning';
        $data['status_text'] = $data['status_text'] ?? ($isApproved ? 'معتمد' : 'للمراجعة (غير معتمد)');
        $meal = MealAllowanceAmounts::fromRow($data);
        $data['meal_separate'] = $meal['separate'];
        foreach ([
            'penalties_details',
            'bonuses_details',
            'allowances_details',
            'advances_details',
            'leave_details',
            'general_deductions_details',
        ] as $listKey) {
            if (! is_array($data[$listKey] ?? null)) {
                $data[$listKey] = [];
            }
        }

        return [(object) $data, $isApproved];
    }
}
