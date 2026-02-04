<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('contents', function (Blueprint $table) {
         $table->id();
         $table->string('section_name')->index(); //اسم القسم: services, hero, about أضفنا index لسرعة البحث
         $table->string('type')->default('text'); // نوع المحتوى: text, image, video, feature
         $table->string('title');
         $table->string('subtitle')->nullable(); // حقل إضافي للعنوان الفرعي
         $table->text('description')->nullable();
         $table->string('image')->nullable();
         $table->string('link')->nullable();
         $table->integer('order')->default(0);
         $table->boolean('is_active')->default(true); // للتحكم في الظهور والاختفاء
         $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
