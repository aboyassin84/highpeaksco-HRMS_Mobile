<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class CustodyMaintenanceController extends Controller
{
    use ResolvesPortalEmployee;

    public function index(): View|RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        $items = [];
        $openKeys = [];
        $mine = collect();
        $requestsReady = true;

        try {
            $payload = $this->hrms()->get('employee/'.(int) $employee->id.'/custody');
            $data = $payload['data'] ?? [];
            $items = $data['items'] ?? [];
            $openKeys = $data['open_keys'] ?? [];
            $itemMap = collect(is_array($items) ? $items : [])->keyBy('key');
            $mine = collect($data['requests'] ?? [])
                ->map(fn ($row) => (object) $row)
                ->take(5)
                ->map(function ($row) use ($itemMap) {
                    $key = (string) ($row->asset_type ?? '').':'.(string) ($row->asset_id ?? '');
                    $named = $itemMap->get($key);
                    $row->asset_kind = $named['kind'] ?? (($row->asset_type ?? '') === 'vehicle' ? 'سيارة' : 'جهاز');
                    $row->asset_label = $named['label'] ?? '';

                    return $row;
                });
        } catch (RuntimeException) {
            $requestsReady = false;
        }

        return view('employee.maintenance.index', compact('employee', 'items', 'openKeys', 'mine', 'requestsReady'));
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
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

        try {
            $this->hrms()->post('employee/'.(int) $employee->id.'/custody', $data);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['asset' => $e->getMessage()]);
        }

        return redirect()->route('employee.maintenance.index')->with('success', 'تم إرسال طلب الصيانة. سيظهر لمسؤول مشروعك حتى تسجيل النتيجة.');
    }
}
