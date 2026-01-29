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
        Schema::create('car_images', function (Blueprint $table) {
            $table->id();
            
            // ربط الصورة بالسيارة عبر المعرف car_id
            // onDelete('cascade') تعني إذا حذفت السيارة، تُحذف صورها تلقائياً
            $table->foreignId('car_id')->constrained('cars')->onDelete('cascade');
            
            $table->string('image_path'); // مسار تخزين الصورة
            $table->boolean('is_main')->default(false); // هل هي الصورة الرئيسية للغلاف؟
            $table->integer('sort_order')->default(0); // ترتيب الصورة (من 1 إلى 14)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_images');
    }
};
