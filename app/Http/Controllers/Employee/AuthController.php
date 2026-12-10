<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('employee.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|numeric',
            'password' => 'required',
        ]);

        $employeeId = (int) $request->employee_id;
        $throttleKey = 'portal-login:'.$request->ip().'|'.$employeeId;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()->withErrors([
                'error' => 'محاولات كثيرة. أعد المحاولة بعد '.ceil($seconds / 60).' دقيقة.',
            ])->withInput($request->only('employee_id'));
        }

        $employee = DB::table('v_employees_portal_full')
            ->where('id', $employeeId)
            ->where('is_active', 1)
            ->first();

        if (! $employee) {
            RateLimiter::hit($throttleKey, 300);

            return back()->withErrors(['error' => 'بيانات الدخول غير صحيحة'])->withInput($request->only('employee_id'));
        }

        $portalUser = DB::table('portal_users')
            ->where('employee_id', $employeeId)
            ->first();

        if (! $portalUser) {
            DB::table('portal_users')->insert([
                'employee_id' => $employeeId,
                'password' => bcrypt('123456789'),
                'is_active' => 1,
                'created_at' => now(),
            ]);
            RateLimiter::clear($throttleKey);
            $this->startForcedPasswordChange($request, $employeeId, $employee->name);

            return redirect()->route('employee.change-password');
        }

        if (! password_verify((string) $request->password, $portalUser->password)) {
            RateLimiter::hit($throttleKey, 300);

            return back()->withErrors(['error' => 'بيانات الدخول غير صحيحة'])->withInput($request->only('employee_id'));
        }

        RateLimiter::clear($throttleKey);

        if (password_verify('123456789', $portalUser->password)) {
            $this->startForcedPasswordChange($request, $employeeId, $employee->name);

            return redirect()->route('employee.change-password');
        }

        $request->session()->regenerate();
        Session::put('employee_logged_in', true);
        Session::put('employee_id', $employeeId);
        Session::put('employee_name', $employee->name);
        Session::put('project_id', $employee->project_id);
        Session::put('previous_last_login', $portalUser->last_login);

        DB::table('portal_users')
            ->where('employee_id', $employeeId)
            ->update(['last_login' => now()]);

        return redirect()->route('employee.dashboard');
    }

    public function showChangePasswordForm()
    {
        if (! Session::get('force_password_change')) {
            return redirect()->route('employee.login');
        }

        $employeeId = Session::get('employee_id');
        $employee = DB::table('v_employees_portal_full')
            ->where('id', $employeeId)
            ->first();

        return view('employee.change-password', compact('employee'));
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (! Session::get('force_password_change')) {
            return redirect()->route('employee.login');
        }

        $employeeId = Session::get('employee_id');
        if (! $employeeId) {
            return redirect()->route('employee.login');
        }

        if ($request->new_password === '123456789') {
            return back()->withErrors(['error' => 'اختر رقماً سرياً غير الرقم الافتراضي.']);
        }

        DB::table('portal_users')->updateOrInsert(
            ['employee_id' => $employeeId],
            [
                'password' => bcrypt($request->new_password),
                'password_changed_at' => now(),
                'is_active' => 1,
                'created_at' => DB::raw('COALESCE(created_at, NOW())'),
            ]
        );

        Session::flush();

        return redirect()->route('employee.login')->with('success', 'تم تغيير الرقم السري بنجاح، يرجى تسجيل الدخول بالرقم الجديد');
    }

    public function logout()
    {
        Session::flush();

        return redirect()->route('employee.login');
    }

    private function startForcedPasswordChange(Request $request, int $employeeId, string $name): void
    {
        $request->session()->regenerate();
        Session::put('force_password_change', true);
        Session::put('employee_id', $employeeId);
        Session::put('employee_name', $name);
    }
}
