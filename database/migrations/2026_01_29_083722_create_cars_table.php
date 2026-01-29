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
            Schema::create('cars', function (Blueprint $table) {
    $table->id();
    $table->string('name',225);
    $table->string('brand');           // ماركة السيارة
    $table->string('model');           // الطراز
    $table->year('year');              // سنة الصنع
    
    // الحقول المالية الجديدة
    $table->decimal('purchase_price', 12, 2); // سعر الشراء 
    $table->decimal('selling_price', 12, 2);  // سعر البيع المعروض 
    
    $table->integer('mileage')->default(0);    // المسافة المقطوعة
    $table->string('color');           // اللون
    $table->string('vin_number')->unique();    // رقم الهيكل
    
    // حالة السيارة في المعرض
    $table->enum('status', ['available', 'sold', 'reserved'])->default('available'); 
    $table->enum('type', ['showroom', 'private'])->default('showroom'); 
    
    $table->text('description')->nullable();   // ملاحظات إضافية
    $table->timestamps();
    
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
