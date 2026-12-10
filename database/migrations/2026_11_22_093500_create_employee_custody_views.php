<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if ($this->viewsWork()) {
            return;
        }

        $hrms = $this->sourceDatabase();
        $this->assertCanRead($hrms);

        DB::statement('DROP VIEW IF EXISTS v_employee_devices');
        DB::statement($this->devicesSql($hrms));

        DB::statement('DROP VIEW IF EXISTS v_employee_vehicles');
        DB::statement($this->vehiclesSql($hrms));
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_employee_devices');
        DB::statement('DROP VIEW IF EXISTS v_employee_vehicles');
    }

    private function viewsWork(): bool
    {
        try {
            DB::select('SELECT 1 FROM v_employee_devices LIMIT 1');
            DB::select('SELECT 1 FROM v_employee_vehicles LIMIT 1');

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function sourceDatabase(): string
    {
        $row = DB::selectOne('SHOW CREATE VIEW `v_employees_portal_full`');
        $sql = '';
        foreach ((array) $row as $value) {
            if (is_string($value) && str_contains(strtoupper($value), 'VIEW')) {
                $sql = $value;
                break;
            }
        }

        $current = (string) DB::getDatabaseName();
        preg_match_all('/(?:from|join)\s+\(*\s*`([A-Za-z0-9_]+)`\.`([A-Za-z0-9_]+)`/i', $sql, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            if ($match[1] !== $current && strlen($match[1]) > 2) {
                return $match[1];
            }
        }

        throw new RuntimeException('تعذر معرفة قاعدة HRMS من v_employees_portal_full');
    }

    private function assertCanRead(string $hrms): void
    {
        try {
            DB::select("SELECT 1 FROM `{$hrms}`.`devices` LIMIT 1");
        } catch (\Throwable $e) {
            $sql = $this->devicesSql($hrms) . ";\n\n" . $this->vehiclesSql($hrms) . ';';
            throw new RuntimeException(
                "مستخدم البوابة ممنوع يقرأ جداول HRMS. افتح phpMyAdmin على قاعدة البوابة ونفّذ:\n\n" . $sql,
                0,
                $e
            );
        }
    }

    private function devicesSql(string $hrms): string
    {
        return "
            CREATE VIEW v_employee_devices AS
            SELECT id, name, brand, type, status, current_employee_id
            FROM `{$hrms}`.`devices`
            WHERE current_employee_id IS NOT NULL
              AND status = 'assigned'
        ";
    }

    private function vehiclesSql(string $hrms): string
    {
        return "
            CREATE VIEW v_employee_vehicles AS
            SELECT v.id, v.name, v.plate_number, a.employee_id
            FROM `{$hrms}`.`vehicle_assignments` a
            INNER JOIN `{$hrms}`.`vehicles` v ON v.id = a.vehicle_id
            WHERE a.employee_id IS NOT NULL
              AND a.return_date IS NULL
        ";
    }
};
