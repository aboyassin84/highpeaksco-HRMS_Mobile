<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RuntimeException;

class InboxController extends Controller
{
    use ResolvesPortalEmployee;

    public function index(Request $request)
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof \Illuminate\Http\RedirectResponse) {
            return $employee;
        }

        $employeeId = (int) $employee->id;
        $search = trim((string) $request->input('q', ''));

        try {
            $this->hrms()->post('employee/'.$employeeId.'/notifications/opened');
        } catch (RuntimeException) {
            // ignore until HRMS notifications are ready
        }
        session(['nav_unread' => 0, 'nav_unread_at' => now()]);

        $allItems = collect();
        try {
            $payload = $this->hrms()->get('employee/'.$employeeId.'/notifications', array_filter([
                'q' => $search !== '' ? $search : null,
            ]));
            $allItems = collect($payload['data'] ?? [])->map(fn ($row) => (object) $row);
            session(['nav_unread' => (int) ($payload['unread'] ?? 0), 'nav_unread_at' => now()]);
        } catch (RuntimeException) {
            $allItems = collect();
        }

        $monthKeys = $allItems
            ->map(function ($item) {
                $created = (string) ($item->created_at ?? '');

                return strlen($created) >= 7 ? substr($created, 0, 7) : null;
            })
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $current = now()->format('Y-m');
        $defaultMonth = $monthKeys->contains($current) ? $current : ($monthKeys->first() ?: $current);
        $month = (string) $request->input('month', $defaultMonth);

        if ($month !== 'all' && ! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = $defaultMonth;
        }

        $items = $allItems;
        if ($month !== 'all') {
            $items = $allItems->filter(fn ($item) => str_starts_with((string) ($item->created_at ?? ''), $month));
        }

        $months = collect();
        foreach ($monthKeys as $key) {
            try {
                $date = Carbon::createFromFormat('!Y-m', $key);
                $months->push([
                    'value' => $key,
                    'label' => $this->arabicMonthLabel($date),
                ]);
            } catch (\Throwable $e) {
                continue;
            }
        }

        return view('employee.inbox', [
            'items' => $items->values(),
            'month' => $month,
            'search' => $search,
            'months' => $months,
            'unreadCount' => 0,
            'totalCount' => $items->count(),
        ]);
    }

    public function read(int $id)
    {
        $employeeId = (int) Session::get('employee_id');
        if ($employeeId > 0) {
            try {
                $this->hrms()->post('employee/'.$employeeId.'/notifications/'.$id.'/read');
            } catch (RuntimeException) {
                // ignore
            }
        }

        return response()->json(['ok' => true]);
    }

    private function arabicMonthLabel(Carbon $date): string
    {
        $names = [
            1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
            5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
            9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
        ];

        return ($names[(int) $date->month] ?? $date->format('F')).' '.$date->year;
    }
}
