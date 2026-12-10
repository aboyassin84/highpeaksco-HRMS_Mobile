<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageController extends Controller
{
    use ResolvesPortalEmployee;

    public function show($path)
    {
        return $this->proxyFile((string) $path, false);
    }

    public function download($path)
    {
        return $this->proxyFile((string) $path, true);
    }

    private function proxyFile(string $path, bool $download): StreamedResponse
    {
        $employeeId = (int) Session::get('employee_id');
        if ($employeeId < 1) {
            abort(401, 'غير مصرح بالوصول');
        }

        try {
            $file = $this->hrms()->file('employee/'.$employeeId.'/file', [
                'path' => $path,
            ], $download);
        } catch (RuntimeException) {
            abort(404, 'الملف غير موجود');
        }

        $disposition = ($download ? 'attachment' : 'inline').'; filename="'.$file['filename'].'"';

        return response()->stream(function () use ($file) {
            echo $file['body'];
        }, 200, [
            'Content-Type' => $file['content_type'],
            'Content-Disposition' => $disposition,
        ]);
    }
}
