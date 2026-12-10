<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class HrmsPortalClient
{
    public function get(string $path, array $query = []): array
    {
        return $this->decode($this->request('get', $path, $query));
    }

    public function post(string $path, array $body = []): array
    {
        return $this->decode($this->request('post', $path, $body));
    }

    /**
     * @return array{body: string, content_type: string, filename: string}
     */
    public function file(string $path, array $query = [], bool $download = false): array
    {
        if ($download) {
            $query['download'] = 1;
        }

        $response = $this->request('get', $path, $query, false);
        if (! $response->successful()) {
            throw new RuntimeException($this->errorMessage($response));
        }

        $disposition = (string) $response->header('Content-Disposition');
        $filename = 'file';
        if (preg_match('/filename="?([^";]+)"?/i', $disposition, $match)) {
            $filename = $match[1];
        }

        return [
            'body' => $response->body(),
            'content_type' => $response->header('Content-Type') ?: 'application/octet-stream',
            'filename' => $filename,
        ];
    }

    private function request(string $method, string $path, array $payload = [], bool $expectJson = true): Response
    {
        $base = rtrim((string) config('services.hrms.portal_url'), '/');
        $token = trim((string) config('services.hrms.portal_token'));

        if ($base === '' || $token === '') {
            throw new RuntimeException('إعدادات الربط مع الشؤون غير مكتملة. أضف HRMS_PORTAL_API_URL و PORTAL_API_TOKEN.');
        }

        $url = $base.'/'.ltrim($path, '/');
        $pending = Http::timeout(25)
            ->connectTimeout(10)
            ->withToken($token)
            ->withHeaders(['X-Portal-Token' => $token]);

        if ($expectJson) {
            $pending = $pending->acceptJson();
        }

        $response = $method === 'post'
            ? $pending->asJson()->post($url, $payload)
            : $pending->get($url, $payload);

        if ($response->status() === 401) {
            throw new RuntimeException('رفضت الشؤون الطلب. تحقق من PORTAL_API_TOKEN.');
        }

        if ($response->status() === 503) {
            throw new RuntimeException('واجهة البوابة غير مفعّلة على سيرفر الشؤون.');
        }

        return $response;
    }

    private function decode(Response $response): array
    {
        $json = $response->json();
        if (! is_array($json)) {
            throw new RuntimeException('تعذر الاتصال بمنظومة الشؤون حالياً.');
        }

        if ($response->failed() || ($json['success'] ?? true) === false) {
            $message = $json['error'] ?? $json['message'] ?? null;
            if (! $message && isset($json['errors']) && is_array($json['errors'])) {
                $first = collect($json['errors'])->flatten()->first();
                $message = is_string($first) ? $first : null;
            }

            throw new RuntimeException((string) ($message ?: 'تعذر جلب البيانات من الشؤون.'));
        }

        return $json;
    }

    private function errorMessage(Response $response): string
    {
        $json = $response->json();
        if (is_array($json) && ! empty($json['error'])) {
            return (string) $json['error'];
        }

        return 'الملف غير متاح حالياً.';
    }
}
