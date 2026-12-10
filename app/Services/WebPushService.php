<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    public function sendToEmployee(int $employeeId, int $notificationId, string $title, string $body, ?string $url = null): int
    {
        $sent = 0;
        $subscriptions = DB::table('portal_push_subscriptions')
            ->where('employee_id', $employeeId)
            ->where('is_active', 1)
            ->get();

        if ($subscriptions->isEmpty()) {
            $this->markRecipient($notificationId, $employeeId, [
                'failed_at' => now(),
                'fail_reason' => 'no_active_subscription',
            ]);

            return 0;
        }

        $webPush = $this->client();
        $targetUrl = $url ?: url('/employee/inbox');
        if (!str_contains($targetUrl, 'notification_id=')) {
            $targetUrl .= (str_contains($targetUrl, '?') ? '&' : '?') . 'notification_id=' . $notificationId;
        }
        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'url' => $targetUrl,
            'notification_id' => $notificationId,
            'icon' => \App\Support\PwaUrl::staticUrl('pwa/notify-icon.png'),
            'badge' => \App\Support\PwaUrl::staticUrl('pwa/notify-badge.png'),
            'image' => \App\Support\PwaUrl::staticUrl('pwa/notify-banner.jpg'),
        ], JSON_UNESCAPED_UNICODE);

        foreach ($subscriptions as $row) {
            $webPush->queueNotification(
                Subscription::create([
                    'endpoint' => $row->endpoint,
                    'publicKey' => $row->p256dh,
                    'authToken' => $row->auth,
                    'contentEncoding' => 'aes128gcm',
                ]),
                $payload
            );
        }

        $hadSuccess = false;
        foreach ($webPush->flush() as $report) {
            $endpoint = $report->getRequest()->getUri()->__toString();
            if ($report->isSuccess()) {
                $hadSuccess = true;
                $sent++;
                continue;
            }

            $expired = $report->isSubscriptionExpired();
            DB::table('portal_push_subscriptions')
                ->where('endpoint', $endpoint)
                ->update([
                    'is_active' => $expired ? 0 : 1,
                    'updated_at' => now(),
                ]);
        }

        $this->markRecipient($notificationId, $employeeId, $hadSuccess
            ? ['sent_at' => now(), 'fail_reason' => null, 'failed_at' => null]
            : ['failed_at' => now(), 'fail_reason' => 'push_failed']
        );

        return $sent;
    }

    private function markRecipient(int $notificationId, int $employeeId, array $values): void
    {
        $values['updated_at'] = now();
        DB::table('portal_notification_recipients')
            ->where('notification_id', $notificationId)
            ->where('employee_id', $employeeId)
            ->update($values);
    }

    private function client(): WebPush
    {
        $public = config('services.webpush.vapid_public_key');
        $private = config('services.webpush.vapid_private_key');
        $subject = config('services.webpush.vapid_subject');

        if (!$public || !$private) {
            throw new \RuntimeException('VAPID keys are missing. Run php artisan pwa:vapid');
        }

        return new WebPush([
            'VAPID' => [
                'subject' => $subject,
                'publicKey' => $public,
                'privateKey' => $private,
            ],
        ]);
    }
}
