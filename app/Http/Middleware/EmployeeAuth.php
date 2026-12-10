<?php
// app/Http/Middleware/EmployeeAuth.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class EmployeeAuth
{
    public function handle($request, Closure $next)
    {
        if (!Session::get('employee_logged_in')) {
            return redirect()->route('employee.login');
        }
        
        return $next($request);
    }
}