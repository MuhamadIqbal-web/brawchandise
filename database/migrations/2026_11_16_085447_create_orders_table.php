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
        Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->string('invoice_number')->unique();
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->string('customer_name');
    $table->string('customer_phone');
    $table->text('shipping_address');
    $table->text('notes')->nullable();
    $table->unsignedBigInteger('total_amount');
    $table->string('payment_proof')->nullable();
    $table->enum('status', [
        'pending_payment', 'pending_verification',
        'processing', 'completed', 'cancelled',
    ])->default('pending_payment');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
