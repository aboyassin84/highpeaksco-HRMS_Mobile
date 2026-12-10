<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class BylawController extends Controller
{
    public function index()
    {
        try {
            $bylaw = DB::table('portal_company_bylaws')->orderByDesc('id')->first();
        } catch (\Throwable $e) {
            $bylaw = null;
        }

        return view('employee.bylaws', compact('bylaw'));
    }
}
