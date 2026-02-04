<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Setting;
use App\Models\DownloadFile;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the landing page with dynamic content.
     */
    public function index()
    {
        // Get all settings and transform them into a key-value array
        $settings = Setting::pluck('value', 'key')->all();

        // Get all active contents ordered by 'order'
        $contents = Content::where('is_active', true)
                           ->orderBy('order', 'asc')
                           ->get();
                           
        $files = DownloadFile::where('is_active', true)
                             ->latest() 
                             ->get();

        return view('welcome', compact('settings', 'contents', 'files'));
    }
}