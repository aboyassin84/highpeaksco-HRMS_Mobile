<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $employeeId = (int) Session::get('employee_id');
        if (!$employeeId) {
            return redirect()->route('employee.login');
        }

        $employee = DB::table('v_employees_portal_full')
            ->where('id', $employeeId)
            ->first();

        if (!$employee) {
            Session::flush();
            return redirect()->route('employee.login')->withErrors(['error' => 'الموظف غير موجود']);
        }

        $availableMonths = $this->availableMonths($employeeId);
        $selectedMonth = $request->get('month', $availableMonths->first()->month ?? null);

        $payrollData = null;
        $isApproved = false;
        if ($selectedMonth) {
            [$payrollData, $isApproved] = $this->loadPayroll($employeeId, $selectedMonth);
        }

        $totalApproved = $availableMonths->where('type', 'approved')->count();
        $totalNetSalary = 0;
        try {
            $since = now()->subMonths(4)->startOfMonth()->toDateString();
            $totalNetSalary = DB::table('v_approved_salary')
                ->where('employee_id', $employeeId)
                ->where('month', '>=', $since)
                ->sum('net_salary');
        } catch (\Throwable $e) {
            $totalNetSalary = 0;
        }

        return view('employee.payrolls.index', compact(
            'employee',
            'availableMonths',
            'selectedMonth',
            'payrollData',
            'isApproved',
            'totalApproved',
            'totalNetSalary'
        ));
    }

    public function getPayrollData(Request $request)
    {
        $employeeId = (int) Session::get('employee_id');
        $month = $request->get('month');

        if (!$employeeId || !$month) {
            return response()->json(['success' => false]);
        }

        [$payrollData, $isApproved] = $this->loadPayroll($employeeId, $month);

        if (!$payrollData) {
            return response()->json(['success' => false]);
        }

        $html = view('employee.payrolls.partials.card', compact('payrollData', 'isApproved'))->render();

        return response()->json([
            'success' => true,
            'is_approved' => $isApproved,
            'html' => $html,
        ]);
    }

    private function availableMonths(int $employeeId)
    {
        $since = now()->subMonths(4)->startOfMonth()->toDateString();
        $months = collect();

        try {
            $approved = DB::table('v_approved_salary')
                ->where('employee_id', $employeeId)
                ->where('month', '>=', $since)
                ->select('month')
                ->distinct()
                ->get();

            foreach ($approved as $row) {
                $key = Carbon::parse($row->month)->format('Y-m');
                $months->put($key, (object) [
                    'month' => Carbon::parse($row->month)->startOfMonth()->toDateString(),
                    'type' => 'approved',
                ]);
            }
        } catch (\Throwable $e) {
            // الفيو غير جاهز
        }

        $previewQuery = $this->previewQuery();
        if ($previewQuery) {
            try {
                $previews = $previewQuery
                    ->where('employee_id', $employeeId)
                    ->where('month', '>=', $since)
                    ->select('month')
                    ->distinct()
                    ->get();

                foreach ($previews as $row) {
                    $key = Carbon::parse($row->month)->format('Y-m');
                    if (!$months->has($key)) {
                        $months->put($key, (object) [
                            'month' => Carbon::parse($row->month)->startOfMonth()->toDateString(),
                            'type' => 'preview',
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                // جدول المعاينة غير مربوط بعد
            }
        }

        return $months->sortByDesc('month')->values();
    }

    private function loadPayroll(int $employeeId, string $month): array
    {
        $monthYm = Carbon::parse($month)->format('Y-m');

        try {
            $approved = DB::table('v_approved_salary')
                ->where('employee_id', $employeeId)
                ->where('month', '>=', Carbon::parse($monthYm.'-01')->startOfMonth()->toDateString())
                ->where('month', '<=', Carbon::parse($monthYm.'-01')->endOfMonth()->toDateString())
                ->first();

            if ($approved) {
                return [$this->normalizeApproved($approved), true];
            }
        } catch (\Throwable $e) {
            // تجاهل
        }

        $previewQuery = $this->previewQuery();
        if ($previewQuery) {
            try {
                $preview = $previewQuery
                    ->where('employee_id', $employeeId)
                    ->where('month', '>=', Carbon::parse($monthYm.'-01')->startOfMonth()->toDateString())
                    ->where('month', '<=', Carbon::parse($monthYm.'-01')->endOfMonth()->toDateString())
                    ->first();

                if ($preview) {
                    return [$this->normalizePreview($preview), false];
                }
            } catch (\Throwable $e) {
                // تجاهل
            }
        }

        return [null, false];
    }

    private function previewQuery()
    {
        foreach (['v_portal_payroll_previews'] as $view) {
            try {
                DB::table($view)->limit(1)->get();

                return DB::table($view);
            } catch (\Throwable $e) {
            }
        }

        try {
            DB::table('portal_payroll_previews')->limit(1)->get();
            DB::table('portal_salary_release')->limit(1)->get();

            return DB::table('portal_payroll_previews as p')
                ->join('portal_salary_release as r', 'r.id', '=', 'p.portal_salary_release_id')
                ->where('r.is_visible', 1)
                ->select('p.*', 'r.generated_at');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function normalizeApproved($row): object
    {
        $data = (array) $row;
        foreach (['penalties_details', 'bonuses_details', 'allowances_details', 'advances_details', 'leave_details', 'general_deductions_details', 'snapshot_data'] as $key) {
            $data[$key] = $this->decodeList($data[$key] ?? null);
        }

        $snapshot = $data['snapshot_data'] ?? [];
        if (is_array($snapshot) && $snapshot) {
            foreach (['penalties_details', 'bonuses_details', 'allowances_details', 'advances_details', 'leave_details'] as $key) {
                if (empty($data[$key]) && !empty($snapshot[$key])) {
                    $data[$key] = $this->decodeList($snapshot[$key]);
                }
            }
        }

        $data['month'] = Carbon::parse($data['month'])->startOfMonth()->toDateString();
        $data['status_text'] = 'معتمد';
        $data['status_class'] = 'success';
        $data['attendance_days'] = $data['attendance_days'] ?? $data['working_days'] ?? $data['actual_working_days'] ?? 0;
        $data['source'] = 'approved';

        return (object) $data;
    }

    private function normalizePreview($row): object
    {
        $payload = $this->decodeObject($row->payload ?? null);

        $data = array_merge($payload, [
            'employee_id' => $row->employee_id ?? ($payload['employee_id'] ?? null),
            'employee_name' => $row->employee_name ?? ($payload['employee_name'] ?? ''),
            'month' => Carbon::parse($row->month ?? now())->startOfMonth()->toDateString(),
            'net_salary' => $row->net_salary ?? ($payload['net_salary'] ?? 0),
            'currency' => $row->currency ?? ($payload['currency'] ?? 'LYD'),
            'generated_at' => $row->generated_at ?? ($row->updated_at ?? null),
        ]);

        foreach (['penalties_details', 'bonuses_details', 'allowances_details', 'advances_details', 'leave_details', 'general_deductions_details'] as $key) {
            $data[$key] = $this->decodeList($data[$key] ?? null);
        }

        $data['attendance_days'] = $data['attendance_days'] ?? $data['working_days'] ?? $data['actual_working_days'] ?? 0;
        $data['status_text'] = 'للمراجعة (غير معتمد)';
        $data['status_class'] = 'warning';
        $data['source'] = 'preview';

        return (object) $data;
    }

    private function decodeObject($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    private function decodeList($value)
    {
        if (is_array($value)) {
            return array_values($value);
        }

        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? array_values($decoded) : [];
        }

        return [];
    }
}
