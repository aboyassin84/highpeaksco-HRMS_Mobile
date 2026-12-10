<?php
// app/Http/Controllers/Employee/ProfileController.php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function show()
    {
        $employeeId = Session::get('employee_id');
        
        if (!$employeeId) {
            return redirect()->route('employee.login');
        }
        
        // جلب بيانات الموظف من الـ View
        $employee = DB::table('v_employees_portal_full')
            ->where('id', $employeeId)
            ->first();
        
        if (!$employee) {
            Session::flush();
            return redirect()->route('employee.login')->withErrors(['error' => 'الموظف غير موجود']);
        }
        
        // إضافة رابط الصورة (يتم عرضها عبر Route مخصص)
        if ($employee->photo) {
            $employee->photo_url = route('employee.image.show', ['path' => $employee->photo]);
        }
        
        // جلب المستندات
        $documents = DB::table('v_employee_documents')
            ->where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // معالجة المستندات وإضافة روابط العرض والتحميل
        $documents = $documents->map(function($doc) {
            $ext = pathinfo($doc->file_path, PATHINFO_EXTENSION);
            $doc->is_image = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
            $doc->view_url = route('employee.image.show', ['path' => $doc->file_path]);
            $doc->download_url = route('employee.image.download', ['path' => $doc->file_path]);
            $doc->extension = strtolower($ext);
            return $doc;
        });
        
        // تصنيف المستندات
        $images = $documents->filter(function($doc) {
            return $doc->is_image;
        });
        
        $files = $documents->filter(function($doc) {
            return !$doc->is_image;
        });
        
        return view('employee.profile', compact('employee', 'documents', 'images', 'files'));
    }
}