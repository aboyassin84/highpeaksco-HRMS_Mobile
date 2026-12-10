<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Support\EmployeeCustody;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CustodyMaintenanceController extends Controller
{
    public function index()
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof \Illuminate\Http\RedirectResponse) {
            return $employee;
        }

        $items = EmployeeCustody::items((int) $employee->id);
        $requestsReady = EmployeeCustody::requestsReady();
        $openKeys = [];
        $mine = collect();
        if ($requestsReady) {
            $openKeys = DB::table('custody_maintenance_requests')
                ->where('employee_id', $employee->id)
                ->where('status', 'open')
                ->get(['asset_type', 'asset_id'])
                ->map(fn ($row) => $row->asset_type . ':' . $row->asset_id)
                ->all();

            $mine = DB::table('custody_maintenance_requests')
                ->where('employee_id', $employee->id)
                ->latest()
                ->limit(5)
                ->get()
                ->map(function ($row) use ($items) {
                    $named = EmployeeCustody::labelFor((string) $row->asset_type, (int) $row->asset_id, $items);
                    $row->asset_kind = $named['kind'];
                    $row->asset_label = $named['label'];

                    return $row;
                });
        }

        return view('employee.maintenance.index', compact('employee', 'items', 'openKeys', 'mine', 'requestsReady'));
    }

    public function store(Request $request)
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof \Illuminate\Http\RedirectResponse) {
            return $employee;
        }

        $data = $request->validate([
            'asset' => ['required', 'regex:/^(vehicle|device):\d+$/'],
            'problem' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'asset.required' => 'يرجى اختيار العهدة.',
            'problem.required' => 'يرجى كتابة المشكلة.',
            'problem.min' => 'يرجى توضيح المشكلة في جملة واضحة.',
        ]);

        if (!EmployeeCustody::requestsReady()) {
            return back()->withErrors(['asset' => 'جدول طلبات الصيانة غير موجود في قاعدة البوابة. يرجى تنفيذ التحديث من مجلد البوابة.']);
        }

        [$type, $assetId] = explode(':', $data['asset']);
        $assetId = (int) $assetId;
        $owned = collect(EmployeeCustody::items((int) $employee->id))->first(fn ($item) => $item['key'] === $type . ':' . $assetId);

        if (!$owned) {
            return back()->withInput()->withErrors(['asset' => 'هذه العهدة غير مسجّلة باسمك حالياً.']);
        }

        $projectId = (int) ($employee->project_id ?? Session::get('project_id') ?? 0);
        if ($projectId === 0) {
            return back()->withInput()->withErrors(['asset' => 'ملفك غير مرتبط بمشروع، يرجى مراجعة الشؤون الإدارية.']);
        }

        $already = DB::table('custody_maintenance_requests')
            ->where('employee_id', $employee->id)
            ->where('asset_type', $type)
            ->where('asset_id', $assetId)
            ->where('status', 'open')
            ->exists();

        if ($already) {
            return back()->withErrors(['asset' => 'يوجد طلب صيانة مفتوح لهذه العهدة بالفعل.']);
        }

        DB::table('custody_maintenance_requests')->insert([
            'employee_id' => $employee->id,
            'project_id' => $projectId,
            'asset_type' => $type,
            'asset_id' => $assetId,
            'problem' => trim($data['problem']),
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('employee.maintenance.index')->with('success', 'تم إرسال طلب الصيانة. سيظهر لمسؤول مشروعك حتى تسجيل النتيجة.');
    }

    private function currentEmployee()
    {
        $employeeId = (int) Session::get('employee_id');
        if (!$employeeId) {
            return redirect()->route('employee.login');
        }

        $employee = DB::table('v_employees_portal_full')->where('id', $employeeId)->first();
        if (!$employee) {
            Session::flush();

            return redirect()->route('employee.login')->withErrors(['error' => 'الموظف غير موجود']);
        }

        return $employee;
    }
}
