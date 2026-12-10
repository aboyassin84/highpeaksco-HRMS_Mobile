<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // جلب ID الموظف من الجلسة
        $employeeId = Session::get('employee_id');
        
        if (!$employeeId) {
            return redirect()->route('employee.login');
        }
        
        // جلب بيانات الموظف من الـ View
        $employee = DB::table('v_employees_portal_full')
            ->where('id', $employeeId)
            ->first();
        
        if (!$employee) {
            Session::flush();
            return redirect()->route('employee.login')->withErrors(['error' => 'الموظف غير موجود']);
        }
        
        $previousLogin = Session::has('previous_last_login')
            ? Session::get('previous_last_login')
            : optional(DB::table('portal_users')->where('employee_id', $employeeId)->first())->last_login;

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