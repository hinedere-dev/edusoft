<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        // إحصائيات بسيطة جداً للوحة التحكم
        $stats = [
            'contents_count' => Content::count(),
            'settings_count' => Setting::count(),
        ];
        return view('dashboard', compact('stats'));
    }
}