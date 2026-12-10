<?php

declare(strict_types=1);

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Concerns\ResolvesPortalEmployee;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    use ResolvesPortalEmployee;

    public function show(): View|RedirectResponse
    {
        $employee = $this->currentEmployee();
        if ($employee instanceof RedirectResponse) {
            return $employee;
        }

        if ($employee->photo) {
            $employee->photo_url = route('employee.image.show', ['path' => $employee->photo]);
        }

        $documents = collect();
        try {
            $payload = $this->hrms()->get('employee/'.(int) $employee->id.'/documents');
            $documents = collect($payload['data'] ?? [])->map(function ($doc) {
                $doc = (object) $doc;
                $ext = strtolower((string) pathinfo((string) ($doc->file_path ?? ''), PATHINFO_EXTENSION));
                $doc->is_image = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
                $doc->view_url = route('employee.image.show', ['path' => $doc->file_path]);
                $doc->download_url = route('employee.image.download', ['path' => $doc->file_path]);
                $doc->extension = $ext;

                return $doc;
            });
        } catch (RuntimeException) {
            $documents = collect();
        }

        $images = $documents->filter(fn ($doc) => $doc->is_image);
        $files = $documents->filter(fn ($doc) => ! $doc->is_image);

        return view('employee.profile', compact('employee', 'documents', 'images', 'files'));
    }
}
