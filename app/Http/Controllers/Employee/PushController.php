<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PushController extends Controller
{
    public function subscribe(Request $request)
    {
        $employeeId = Session::get('employee_id');
        if (!$employeeId) {
            return response()->json(['ok' => false, 'error' => 'unauthenticated'], 401);
        }

        $data = $request->validate([
            'endpoint' => 'required|string|max:2048',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        $payload = [
            'employee_id' => $employeeId,
            'p256dh' => $data['keys']['p256dh'],
            'auth' => $data['keys']['auth'],
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'is_active' => 1,
            'updated_at' => now(),
        ];

        $existing = DB::table('portal_push_subscriptions')->where('endpoint', $data['endpoint'])->first();
        if ($existing) {
            DB::table('portal_push_subscriptions')->where('id', $existing->id)->update($payload);
        } else {
            $payload['endpoint'] = $data['endpoint'];
            $payload['created_at'] = now();
            DB::table('portal_push_subscriptions')->insert($payload);
        }

        return response()->json(['ok' => true]);
    }

    public function unsubscribe(Request $request)
    {
        $data = $request->validate([
            'endpoint' => 'required|string|max:2048',
        ]);

        DB::table('portal_push_subscriptions')
            ->where('employee_id', Session::get('employee_id'))
            ->where('endpoint', $data['endpoint'])
            ->update([
                'is_active' => 0,
                'updated_at' => now(),
            ]);

        return response()->json(['ok' => true]);
    }

    public function delivered(int $id)
    {
        $this->touchRecipient($id, 'delivered_at');

        return response()->json(['ok' => true]);
    }

    public function opened(int $id)
    {
        $this->touchRecipient($id, 'clicked_at', [
            'read_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    private function touchRecipient(int $notificationId, string $column, array $extra = []): void
    {
        $employeeId = Session::get('employee_id');
        $row = DB::table('portal_notification_recipients')
            ->where('notification_id', $notificationId)
            ->where('employee_id', $employeeId)
            ->first();

        if (!$row) {
            return;
        }

        $values = array_merge($extra, ['updated_at' => now()]);
        if (empty($row->{$column})) {
            $values[$column] = now();
        }
        if (isset($values['read_at']) && !empty($row->read_at)) {
            unset($values['read_at']);
        }

        DB::table('portal_notification_recipients')
            ->where('id', $row->id)
            ->update($values);
    }
}
