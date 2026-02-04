<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExcelUploadController extends Controller
{
    public function index()
    {
        return view('admin.upload');
    }

        
   public function store(Request $request)
        {
             // 1. التحقق من البيانات
             $request->validate([
                'title' => 'required|string|max:255',
                'excel_file' => 'required|mimes:xlsx,xls,csv|max:2048',
         ]);

             // 2. تحديد المسار المطلوب (داخل uploads/excel_students)
             $destinationPath = public_path('uploads/excel_students');

            // 3. التأكد من وجود المجلد، وإذا لم يوجد يتم إنشاؤه تلقائياً
                if (!file_exists($destinationPath)) {
           // إنشاء المجلد بصلاحيات 0755 مع السماح بإنشاء المجلدات الأب (Recursive)
               mkdir($destinationPath, 0755, true);
    }

         // 4. تجهيز الملف ونقله
             $file = $request->file('excel_file');
             $fileName = time() . '_' . $file->getClientOriginalName();
    
             $file->move($destinationPath, $fileName);
             return back()->with('success', 'File uploaded and saved successfully in student_files folder.');
            
    }
}