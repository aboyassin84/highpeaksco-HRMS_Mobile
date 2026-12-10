<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use ResolvesPortalEmployee;

    public function index(): View|RedirectResponse
    {
        // جلب ID الموظف من الجلسة
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        $employeeId = (int) $employee->id;
        
        $previousLogin = Session::get('previous_last_login');
        if (! $previousLogin) {
            try {
                $previousLogin = optional(DB::table('portal_users')->where('employee_id', $employeeId)->first())->last_login;
            } catch (\Throwable) {
                $previousLogin = null;
            }
        }

        $lastVisitDate = 'أول زيارة لك';
        $lastVisitExact = null;
        if (!empty($previousLogin)) {
            $visitedAt = Carbon::parse($previousLogin)->timezone('Africa/Cairo')->locale('ar');
            $lastVisitDate = $visitedAt->diffForHumans();
            $lastVisitExact = $visitedAt->translatedFormat('l d F Y - h:i A');
        }

        return view('employee.dashboard', compact('employee', 'lastVisitDate', 'lastVisitExact'));
    }
}