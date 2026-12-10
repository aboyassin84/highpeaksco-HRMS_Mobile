<?php
namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $employeeId = Session::get('employee_id');

        if (!$employeeId) {
            return redirect()->route('employee.login');
        }

        Carbon::setLocale('ar');

        $employee = DB::table('v_employees_portal_full')
            ->where('id', $employeeId)
            ->first();

        $monthsData = [];

        for ($i = 0; $i < 3; $i++) {
            $date = Carbon::now()->subMonths($i);
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();
            $limit = $date->isSameMonth(Carbon::now()) ? Carbon::now()->startOfDay() : $end->copy();

            $records = DB::table('v_attendance')
                ->where('employee_id', $employeeId)
                ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->get()
                ->keyBy(function ($row) {
                    return Carbon::parse($row->date)->format('Y-m-d');
                });

            $holidays = $this->holidayDates($start, $end);

            $presentCount = 0;
            $lateCount = 0;
            $earlyLeaveCount = 0;
            $absentCount = 0;
            $leaveCount = 0;
            $noRecordCount = 0;
            $weekendCount = 0;
            $attendances = collect();

            for ($day = $start->copy(); $day->lte($limit); $day->addDay()) {
                if ($day->isFriday()) {
                    $weekendCount++;
                    continue;
                }

                $key = $day->format('Y-m-d');
                $att = $records->get($key);
                $isHoliday = isset($holidays[$key]);

                $mapped = $this->mapDay($day, $att, false, $isHoliday);

                if ($mapped['status'] === 'weekend' || $mapped['status'] === 'holiday') {
                    continue;
                } elseif ($mapped['status'] === 'absent') {
                    $absentCount++;
                } elseif ($this->isLeave($mapped['status'])) {
                    $leaveCount++;
                } elseif ($mapped['status'] === 'no_record') {
                    $noRecordCount++;
                } else {
                    $presentCount++;
                    if ($mapped['status'] === 'late' || $mapped['late_minutes'] > 0) {
                        $lateCount++;
                    }
                    if ($mapped['status'] === 'early_leave' || $mapped['early_leave_minutes'] > 0) {
                        $earlyLeaveCount++;
                    }
                }

                $attendances->push($mapped);
            }

            $rateBase = $presentCount + $absentCount + $noRecordCount;
            $attendanceRate = $rateBase > 0 ? round($presentCount / $rateBase * 100, 1) : 0;

            $monthsData[] = [
                'month_name' => $date->translatedFormat('F Y'),
                'stats' => [
                    'present' => $presentCount,
                    'late' => $lateCount,
                    'early_leave' => $earlyLeaveCount,
                    'absent' => $absentCount,
                    'leave' => $leaveCount,
                    'no_record' => $noRecordCount,
                    'weekend' => $weekendCount,
                    'total_days' => $attendances->count(),
                    'attendance_rate' => $attendanceRate,
                ],
                'attendances' => $attendances,
            ];
        }

        return view('employee.attendance', compact('employee', 'monthsData'));
    }

    private function mapDay(Carbon $day, $att, bool $isFriday, bool $isHoliday): array
    {
        $hasIn = $att && !empty($att->check_in);
        $hasOut = $att && !empty($att->check_out);
        $hasPresence = $hasIn || $hasOut;
        $normalized = $this->normalizeStatus($att->status ?? null, $hasPresence);

        if ($normalized === 'no_record' && $isFriday) {
            $normalized = 'weekend';
        } elseif ($normalized === 'no_record' && $isHoliday) {
            $normalized = 'holiday';
        }

        return [
            'date' => $day->format('d/m'),
            'day_name' => $day->translatedFormat('l'),
            'check_in' => $hasIn ? substr($att->check_in, 0, 5) : '--:--',
            'check_out' => $hasOut ? substr($att->check_out, 0, 5) : '--:--',
            'status' => $normalized,
            'late_minutes' => (int) ($att->late_minutes ?? 0),
            'early_leave_minutes' => (int) ($att->early_leave_minutes ?? 0),
            'has_presence' => $hasPresence,
        ];
    }

    private function normalizeStatus(?string $status, bool $hasPresence): string
    {
        $raw = trim((string) $status);
        $folded = $this->foldArabic($raw);

        if ($folded === '' && !$hasPresence) {
            return 'no_record';
        }

        if (str_contains($folded, 'غياب') || $folded === 'absent') {
            return 'absent';
        }

        if (
            str_contains($folded, 'اجاز') ||
            str_contains($folded, 'إجاز') ||
            str_contains($folded, 'leave') ||
            str_contains($folded, 'sick')
        ) {
            return 'leave';
        }

        if (str_contains($folded, 'مبكر') || str_contains($folded, 'early')) {
            return 'early_leave';
        }

        if (str_contains($folded, 'تاخير') || str_contains($folded, 'متأخر') || $folded === 'late') {
            return 'late';
        }

        if ($hasPresence || str_contains($folded, 'حاضر') || $folded === 'present') {
            return 'present';
        }

        return 'no_record';
    }

    private function isLeave(string $status): bool
    {
        return in_array($status, ['leave', 'sick_leave', 'unpaid_leave'], true);
    }

    private function foldArabic(string $value): string
    {
        $value = mb_strtolower($value);
        $value = str_replace(['أ', 'إ', 'آ', 'ة', 'ى', 'ئ', 'ؤ'], ['ا', 'ا', 'ا', 'ه', 'ي', 'ي', 'و'], $value);

        return $value;
    }

    private function holidayDates(Carbon $start, Carbon $end): array
    {
        try {
            return DB::table('holidays')
                ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->pluck('date')
                ->mapWithKeys(function ($date) {
                    return [Carbon::parse($date)->format('Y-m-d') => true];
                })
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
