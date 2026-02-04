<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            // 1. قسم الهيرو (الرئيسي) - يدعم رفع ملف الآن
            [
                'section_name' => 'hero',
                'title'        => 'Your Academic Future Starts Here',
                'description'  => 'We provide integrated educational consultancy to secure your university seat and facilitate all registration procedures with ease.',
                'order'        => 1,
            ],

            // 2. أقسام الخدمات - العميل سيعدل نصوصها فقط
            [
                'section_name' => 'service_1',
                'title'        => 'University Admissions',
                'description'  => 'We guarantee your admission to both public and private universities with exclusive discounts and the best prices.',
                'order'        => 2,
            ],
            [
                'section_name' => 'service_2',
                'title'        => 'Student Support',
                'description'  => 'Comprehensive guidance throughout your academic journey, from registration to graduation.',
                'order'        => 3,
            ],
            [
                'section_name' => 'service_3',
                'title'        => 'Educational Consultancy',
                'description'  => 'Expert advice to help you choose the right major and university that fits your career goals.',
                'order'        => 4,
            ],

            // 3. قسم المميزات أو "عن الشركة"
            [
                'section_name' => 'features',
                'title'        => '24/7 Student Support',
                'description'  => 'Our dedicated team is available around the clock to answer your inquiries via WhatsApp and direct calls.',
                'order'        => 5,
            ],
             //4. قسم المميزات أو "عن الشركة"
            [
                'section_name' => 'Download Files Section',
                'title'        => 'Academic Resources & Files',
                'description'  => 'Access our exclusive collection of educational guides and spreadsheets.',
                'order'        => 6,
            ],

        ];

        foreach ($sections as $section) {
            // استخدام updateOrCreate يضمن عدم تكرار البيانات عند إعادة تشغيل الـ Seeder
            Content::updateOrCreate(
                ['section_name' => $section['section_name']], // المفتاح الفريد
                $section // البيانات المراد حفظها أو تحديثها
            );
        }
    }
}