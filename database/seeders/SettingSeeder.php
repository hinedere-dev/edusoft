<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $settings = [
           
        ['key' => 'site_name', 'value' => 'EduOkul'],
        ['key' => 'description', 'value' => 'Your Bridge to Academic Success'],
        ['key' => 'logo', 'value' => 'uploads/settings/logo.png'],
        ['key' => 'phone', 'value' => '+90 5XX XXX XX XX'],
        ['key' => 'email', 'value' => 'info@eduokul.com'],
        ['key' => 'address', 'value' => 'Istanbul, Turkey'],
        ['key' => 'facebook', 'value' => 'https://facebook.com/eduokul'],
        ['key' => 'twitter', 'value' => 'https://twitter.com/eduokul'],
    ];

    foreach ($settings as $setting) {
        \DB::table('settings')->updateOrInsert(['key' => $setting['key']], $setting);
    }
    }
}
