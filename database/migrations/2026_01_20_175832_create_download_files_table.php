<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('download_files', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // اسم البرنامج/الملف
        $table->text('description')->nullable(); // شرح البرنامج
        $table->string('file_extension'); // الصيغة (XLSM, EXE, etc.)
        $table->string('storage_path'); // مسار الملف الفعلي في السيرفر
        $table->string('file_category')->nullable(); // تصنيف (SaaS/Tools) لسهولة الفلترة مستقبلاً
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('download_files');
    }
};
