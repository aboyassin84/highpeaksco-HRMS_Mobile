<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class EmployeeAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Session::get('employee_logged_in')) {
            return redirect()->route('employee.login');
        }

        return $next($request);
    }
}
