<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RuntimeException;

class PushController extends Controller
{
    use ResolvesPortalEmployee;

    public function subscribe(Request $request)
    {
        $employeeId = (int) Session::get('employee_id');
        if ($employeeId < 1) {
            return response()->json(['ok' => false, 'error' => 'unauthenticated'], 401);
        }

        $data = $request->validate([
            'endpoint' => 'required|string|max:2048',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        try {
            $this->hrms()->post('employee/'.$employeeId.'/push/subscribe', [
                'endpoint' => $data['endpoint'],
                'keys' => $data['keys'],
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
            ]);
        } catch (RuntimeException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 503);
        }

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request)
    {
        $request->validate([
            'endpoint' => 'required|string|max:2048',
        ]);

        return response()->json(['ok' => true]);
    }

    public function delivered(int $id)
    {
        return $this->opened($id);
    }

    public function opened(int $id)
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
}
