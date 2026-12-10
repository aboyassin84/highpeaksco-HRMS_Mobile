<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ImageController extends Controller
{
    public function show($path)
    {
        $fullPath = $this->authorizedFile($path);

        $extension = strtolower((string) pathinfo($fullPath, PATHINFO_EXTENSION));
        $contentType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'bmp' => 'image/bmp',
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'txt' => 'text/plain',
            default => 'application/octet-stream',
        };

        return response()->file($fullPath, ['Content-Type' => $contentType]);
    }

    public function download($path)
    {
        $fullPath = $this->authorizedFile($path);

        return response()->download($fullPath, basename($fullPath));
    }

    private function authorizedFile($path): string
    {
        $employeeId = (int) Session::get('employee_id');
        if ($employeeId < 1) {
            abort(401, 'غير مصرح بالوصول');
        }

        $relative = $this->normalizeRelative((string) $path);
        if ($relative === '' || ! $this->employeeOwnsPath($employeeId, $relative)) {
            abort(404, 'الملف غير موجود');
        }

        $fullPath = $this->resolveExistingFile($relative);
        if (! $fullPath) {
            abort(404, 'الملف غير موجود');
        }

        return $fullPath;
    }

    private function employeeOwnsPath(int $employeeId, string $relative): bool
    {
        $candidates = [];

        try {
            $photo = DB::table('v_employees_portal_full')->where('id', $employeeId)->value('photo');
            if (is_string($photo) && $photo !== '') {
                $candidates[] = $photo;
            }
        } catch (\Throwable $e) {
            // ignore
        }

        try {
            $docs = DB::table('v_employee_documents')
                ->where('employee_id', $employeeId)
                ->pluck('file_path');
            foreach ($docs as $docPath) {
                if (is_string($docPath) && $docPath !== '') {
                    $candidates[] = $docPath;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        foreach ($candidates as $stored) {
            if ($this->pathsMatch($stored, $relative)) {
                return true;
            }
        }

        return false;
    }

    private function pathsMatch(string $stored, string $requested): bool
    {
        $stored = $this->normalizeRelative($stored);
        $requested = $this->normalizeRelative($requested);
        if ($stored === '' || $requested === '') {
            return false;
        }
        if ($stored === $requested) {
            return true;
        }

        return str_ends_with($stored, '/'.$requested) || str_ends_with($requested, '/'.$stored);
    }

    private function normalizeRelative(string $path): string
    {
        $path = rawurldecode(str_replace('\\', '/', $path));
        $path = preg_replace('#^https?://[^/]+/#i', '', $path) ?: $path;
        $path = ltrim($path, '/');
        foreach (['public/storage/', 'storage/app/public/', 'storage/'] as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $path = substr($path, strlen($prefix));
                break;
            }
        }

        if ($path === '' || str_contains($path, "\0")) {
            return '';
        }

        $parts = [];
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                return '';
            }
            $parts[] = $segment;
        }

        return implode('/', $parts);
    }

    private function resolveExistingFile(string $relative): ?string
    {
        $roots = [
            base_path('../tzqjcipe_HRMS/public/storage'),
            base_path('../tzqjcipe_HRMS/storage/app/public'),
            base_path('../HRMS/public/storage'),
            base_path('../public/storage'),
        ];

        foreach ($roots as $root) {
            $rootReal = realpath($root);
            if (! $rootReal) {
                continue;
            }
            $candidate = $rootReal.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);
            $real = realpath($candidate);
            if ($real && is_file($real) && str_starts_with($real, $rootReal)) {
                return $real;
            }
        }

        return null;
    }
}
