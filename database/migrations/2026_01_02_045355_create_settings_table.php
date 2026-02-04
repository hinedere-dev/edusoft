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
       

        Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('key')->unique(); // مثلاً: site_name, logo, phone
        $table->text('value')->nullable(); // القيمة المقابلة لكل مفتاح
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
