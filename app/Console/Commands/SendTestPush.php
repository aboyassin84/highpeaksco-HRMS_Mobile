<?php

namespace App\Console\Commands;

use App\Services\WebPushService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendTestPush extends Command
{
    protected $signature = 'pwa:test-push {employee_id} {--title=تجربة إشعار} {--body=هذا إشعار تجريبي من بوابة الموظفين}';

    protected $description = 'Send a test Web Push notification to one employee';

    public function handle(WebPushService $webPush): int
    {
        $employeeId = (int) $this->argument('employee_id');
        $title = (string) $this->option('title');
        $body = (string) $this->option('body');
        $url = url('/employee/dashboard');

        $notificationId = DB::table('portal_notifications')->insertGetId([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'employee_ids' => json_encode([$employeeId]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('portal_notification_recipients')->insert([
            'notification_id' => $notificationId,
            'employee_id' => $employeeId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sent = $webPush->sendToEmployee($employeeId, $notificationId, $title, $body, $url);
        $this->info("notification_id={$notificationId} sent_devices={$sent}");

        return $sent > 0 ? self::SUCCESS : self::FAILURE;
    }
}
