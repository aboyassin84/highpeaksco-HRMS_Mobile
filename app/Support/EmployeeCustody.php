<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class EmployeeCustody
{
    public static function hasAny(int $employeeId): bool
    {
        return self::items($employeeId) !== [];
    }

    /** @return array<int, array{key: string, kind: string, label: string}> */
    public static function items(int $employeeId): array
    {
        try {
            return array_merge(self::vehicles($employeeId), self::devices($employeeId));
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function requestsReady(): bool
    {
        try {
            DB::table('custody_maintenance_requests')->limit(1)->get();

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function labelFor(string $type, int $id, array $items = []): array
    {
        $key = $type . ':' . $id;
        foreach ($items as $item) {
            if (($item['key'] ?? '') === $key) {
                return [
                    'kind' => $item['kind'],
                    'label' => $item['label'],
                ];
            }
        }

        $kind = $type === 'vehicle' ? 'سيارة' : 'جهاز';
        $label = self::lookupAssetName($type, $id);

        return [
            'kind' => $kind,
            'label' => $label !== '' ? $label : $kind,
        ];
    }

    private static function lookupAssetName(string $type, int $id): string
    {
        try {
            if ($type === 'vehicle') {
                $vehicle = DB::table('vehicles')->where('id', $id)->first(['name', 'plate_number']);
                if ($vehicle) {
                    return trim($vehicle->name . ' — ' . $vehicle->plate_number, ' —');
                }
            }

            if ($type === 'device') {
                $device = DB::table('devices')->where('id', $id)->first(['name', 'brand', 'type']);
                if ($device) {
                    return trim(($device->name ?: $device->type) . ($device->brand ? ' · ' . $device->brand : ''));
                }
            }
        } catch (\Throwable $e) {
        }

        return '';
    }

    private static function vehicles(int $employeeId): array
    {
        foreach (['v_employee_vehicles', 'vehicle_assignments'] as $source) {
            try {
                $query = $source === 'v_employee_vehicles'
                    ? DB::table($source)->where('employee_id', $employeeId)
                    : DB::table('vehicle_assignments')
                        ->join('vehicles', 'vehicles.id', '=', 'vehicle_assignments.vehicle_id')
                        ->where('vehicle_assignments.employee_id', $employeeId)
                        ->whereNull('vehicle_assignments.return_date')
                        ->select('vehicles.id', 'vehicles.name', 'vehicles.plate_number');

                $rows = $source === 'v_employee_vehicles'
                    ? $query->get(['id', 'name', 'plate_number'])
                    : $query->get();

                return $rows->map(fn ($vehicle) => [
                    'key' => 'vehicle:' . $vehicle->id,
                    'kind' => 'سيارة',
                    'label' => trim($vehicle->name . ' — ' . $vehicle->plate_number, ' —'),
                ])->all();
            } catch (\Throwable $e) {
            }
        }

        return [];
    }

    private static function devices(int $employeeId): array
    {
        foreach (['v_employee_devices', 'devices'] as $source) {
            try {
                $query = DB::table($source)->where('current_employee_id', $employeeId);
                if ($source === 'devices') {
                    $query->where(function ($inner) {
                        $inner->where('status', 'assigned')->orWhereNull('status');
                    });
                }

                return $query->get(['id', 'name', 'brand', 'type'])->unique('id')->map(fn ($device) => [
                    'key' => 'device:' . $device->id,
                    'kind' => 'جهاز',
                    'label' => trim(($device->name ?: $device->type) . ($device->brand ? ' · ' . $device->brand : '')),
                ])->values()->all();
            } catch (\Throwable $e) {
            }
        }

        return [];
    }
}
