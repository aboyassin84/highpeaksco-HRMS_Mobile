<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class BylawController extends Controller
{
    use ResolvesPortalEmployee;

    public function index(): View|RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        $bylaw = null;
        try {
            $payload = $this->hrms()->get('bylaw');
            if (! empty($payload['data']) && is_array($payload['data'])) {
                $bylaw = (object) $payload['data'];
            }
        } catch (RuntimeException) {
            $bylaw = null;
        }

        return view('employee.bylaws', compact('bylaw'));
    }
}
