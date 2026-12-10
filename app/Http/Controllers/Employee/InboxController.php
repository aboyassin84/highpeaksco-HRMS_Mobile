<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class InboxController extends Controller
{
    public function index(Request $request)
    {
        $employeeId = Session::get('employee_id');
        $search = trim((string) $request->input('q', ''));

        try {
            DB::table('portal_notification_recipients')
                ->where('employee_id', $employeeId)
                ->where(function ($query) {
                    $query->whereNull('read_at')->orWhereNull('delivered_at');
                })
                ->update([
                    'delivered_at' => DB::raw('COALESCE(delivered_at, NOW())'),
                    'read_at' => DB::raw('COALESCE(read_at, NOW())'),
                    'clicked_at' => DB::raw('COALESCE(clicked_at, NOW())'),
                    'updated_at' => now(),
                ]);
        } catch (\Throwable $e) {
            // ignore until tables exist
        }
        session(['nav_unread' => 0, 'nav_unread_at' => now()]);

        $monthKeys = collect();
        try {
            $monthKeys = DB::table('portal_notification_recipients as r')
                ->join('portal_notifications as n', 'n.id', '=', 'r.notification_id')
                ->where('r.employee_id', $employeeId)
                ->selectRaw("DATE_FORMAT(n.created_at, '%Y-%m') as ym")
                ->distinct()
                ->orderByDesc('ym')
                ->pluck('ym')
                ->filter();
        } catch (\Throwable $e) {
            $monthKeys = collect();
        }

        $current = now()->format('Y-m');
        $defaultMonth = $monthKeys->contains($current) ? $current : ($monthKeys->first() ?: $current);
        $month = (string) $request->input('month', $defaultMonth);

        $monthDate = now()->startOfMonth();
        if ($month !== 'all') {
            try {
                $monthDate = Carbon::createFromFormat('!Y-m', $month)->startOfMonth();
            } catch (\Throwable $e) {
                $month = $defaultMonth;
                $monthDate = Carbon::createFromFormat('!Y-m', $month)->startOfMonth();
            }
        }

        $query = DB::table('portal_notification_recipients as r')
            ->join('portal_notifications as n', 'n.id', '=', 'r.notification_id')
            ->where('r.employee_id', $employeeId);

        if ($search !== '') {
            $query->where(function ($inner) use ($search) {
                $inner->where('n.title', 'like', '%'.$search.'%')
                    ->orWhere('n.body', 'like', '%'.$search.'%');
            });
        }

        if ($month !== 'all') {
            $query->whereBetween('n.created_at', [
                $monthDate->copy()->startOfMonth()->toDateTimeString(),
                $monthDate->copy()->endOfMonth()->toDateTimeString(),
            ]);
        }

        $items = $query->orderByDesc('n.created_at')
            ->select(
                'n.id',
                'n.title',
                'n.body',
                'n.created_at',
                'r.delivered_at',
                'r.read_at',
                'r.sent_at'
            )
            ->limit(200)
            ->get();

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
            'items' => $items,
            'month' => $month,
            'search' => $search,
            'months' => $months,
            'unreadCount' => 0,
            'totalCount' => $items->count(),
        ]);
    }

    public function read(int $id)
    {
        $employeeId = Session::get('employee_id');
        DB::table('portal_notification_recipients')
            ->where('notification_id', $id)
            ->where('employee_id', $employeeId)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'clicked_at' => now(),
                'updated_at' => now(),
            ]);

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
