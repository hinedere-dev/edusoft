<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        // Pluck settings into a key-value array for easy access in the view
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings and handle file uploads (Logo/Icon).
     */
   public function update(Request $request)
{
    // نأخذ كل البيانات ما عدا التوكن
    $data = $request->except('_token');

    foreach ($data as $key => $value) {
        
        if ($request->hasFile($key)) {
            // 1. حذف الملف القديم يدوياً من المجلد العام
            $oldSetting = Setting::where('key', $key)->first();
            if ($oldSetting && $oldSetting->value && file_exists(public_path($oldSetting->value))) {
                unlink(public_path($oldSetting->value));
            }

            // 2. معالجة رفع الملف الجديد إلى مجلد public/uploads/settings
            $file = $request->file($key);
            $fileName = $key . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            // نقل الملف يدوياً بدلاً من استخدام Store
            $file->move(public_path('uploads/settings'), $fileName);
            
            // نحدث قيمة الـ value لتخزين المسار الجديد في قاعدة البيانات
            $value = 'uploads/settings/' . $fileName;
        }

        // 3. تحديث أو إنشاء الإعداد في قاعدة البيانات (كما هو في كودكِ الأصلي)
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    return back()->with('success', 'Global settings updated successfully!');
}

}