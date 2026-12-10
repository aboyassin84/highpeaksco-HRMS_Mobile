<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use RuntimeException;

class AuthController extends Controller
{
    use ResolvesPortalEmployee;

    public function showLoginForm(): View
    {
        return view('employee.login');
    }

    public function login(Request $request): RedirectResponse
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

        try {
            $employee = $this->fetchEmployee($employeeId, true);
        } catch (RuntimeException $e) {
            RateLimiter::hit($throttleKey, 300);

            return back()->withErrors(['error' => $e->getMessage()])->withInput($request->only('employee_id'));
        }

        if (! $employee || empty($employee->is_active)) {
            RateLimiter::hit($throttleKey, 300);

            return back()->withErrors(['error' => 'بيانات الدخول غير صحيحة'])->withInput($request->only('employee_id'));
        }

        try {
            $portalUser = DB::table('portal_users')
                ->where('employee_id', $employeeId)
                ->first();
        } catch (QueryException $e) {
            return back()->withErrors([
                'error' => 'جدول portal_users غير موجود في قاعدة البوابة. أنشئه يدوياً (بدون migrate).',
            ])->withInput($request->only('employee_id'));
        }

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

    public function showChangePasswordForm(): View|RedirectResponse
    {
        if (! Session::get('force_password_change')) {
            return redirect()->route('employee.login');
        }

        $employeeId = (int) Session::get('employee_id');
        try {
            $employee = $this->fetchEmployee($employeeId);
        } catch (RuntimeException) {
            $employee = (object) ['name' => Session::get('employee_name')];
        }

        return view('employee.change-password', compact('employee'));
    }

    public function changePassword(Request $request): RedirectResponse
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

    public function logout(): RedirectResponse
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
