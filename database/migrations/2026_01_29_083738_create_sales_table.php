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
          Schema::create('sales', function (Blueprint $table) {
    $table->id();
     $table->string('password');
    // ربط البيع بالسيارة
    $table->foreignId('car_id')->constrained('cars')->onDelete('cascade');
    
    $table->string('buyer_name');       // اسم المشتري
    // $table->string('buyer_phone');      // رقم هاتف المشتري
    $table->decimal('final_price', 12, 2); // سعر البيع النهائي
    $table->date('sale_date');          // تاريخ البيع
    $table->enum('payment_method', ['cash', 'finance', 'transfer']); // طريقة الدفع
    
    $table->decimal('commission', 10, 2)->default(0); // العمولة إن وجدت
    $table->text('notes')->nullable();  // ملاحظات العملية
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
