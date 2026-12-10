<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    private const CATEGORIES = ['leave', 'absence', 'late', 'early_leave'];
    private const LEAVE_TYPES = ['annual', 'sick', 'unpaid', 'other', 'official'];

    public function index()
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof \Illuminate\Http\RedirectResponse) {
            return $employee;
        }

        $from = now()->subMonth()->startOfMonth()->toDateString();

        $requests = DB::table('portal_employee_requests')
            ->where('employee_id', $employee->id)
            ->where(function ($query) use ($from) {
                $query->whereDate('created_at', '>=', $from)
                    ->orWhereDate('start_date', '>=', $from);
            })
            ->orderByDesc('created_at')
            ->get();

        $currentMonthLabel = now()->translatedFormat('F Y');
        $previousMonthLabel = now()->subMonth()->translatedFormat('F Y');

        return view('employee.requests.index', compact(
            'employee',
            'requests',
            'currentMonthLabel',
            'previousMonthLabel'
        ));
    }

    public function store(Request $request)
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof \Illuminate\Http\RedirectResponse) {
            return $employee;
        }

        $category = $request->input('category');
        $isRange = in_array($category, ['leave', 'absence'], true);
        $isTimed = in_array($category, ['late', 'early_leave'], true);
        $minDate = $isRange ? Carbon::tomorrow()->toDateString() : Carbon::today()->toDateString();

        $validated = $request->validate([
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'leave_type' => [
                Rule::requiredIf($category === 'leave'),
                'nullable',
                Rule::in(self::LEAVE_TYPES),
            ],
            'start_date' => ['required', 'date', 'after_or_equal:' . $minDate],
            'end_date' => $isRange
                ? ['required', 'date', 'after_or_equal:start_date']
                : ['nullable', 'date'],
            'request_time' => $isTimed ? ['required', 'date_format:H:i'] : ['nullable'],
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'start_date.after_or_equal' => $isRange
                ? 'تاريخ الإجازة أو الغياب يجب أن يبدأ من الغد.'
                : 'لا يمكن اختيار تاريخ سابق.',
            'end_date.after_or_equal' => 'تاريخ النهاية يجب ألا يسبق تاريخ البداية.',
            'request_time.required' => 'حدد الوقت.',
        ]);

        $start = Carbon::parse($validated['start_date'])->toDateString();
        $end = $isRange
            ? Carbon::parse($validated['end_date'])->toDateString()
            : $start;

        $projectId = $employee->project_id
            ?? DB::table('employees')->where('id', $employee->id)->value('project_id');

        DB::table('portal_employee_requests')->insert([
            'employee_id' => $employee->id,
            'project_id' => $projectId ?: null,
            'category' => $validated['category'],
            'leave_type' => $category === 'leave' ? $validated['leave_type'] : null,
            'start_date' => $start,
            'end_date' => $end,
            'request_time' => $isTimed ? $validated['request_time'] : null,
            'reason' => $validated['reason'],
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('employee.requests.index')
            ->with('success', 'تم إرسال الطلب وهو قيد المراجعة.');
    }

    private function currentEmployee()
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

        return $employee;
    }
}
