<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->string('customer_email')->nullable()->after('customer_phone');
        $table->string('rejection_reason', 300)->nullable();
        $table->string('shipping_courier', 50)->nullable();
        $table->string('tracking_number', 60)->nullable();
        $table->timestamp('shipped_at')->nullable();
    });

    // Tambah status "shipped" ke kolom enum
    DB::statement("ALTER TABLE orders MODIFY status
        ENUM('pending_payment','pending_verification','processing','shipped','completed','cancelled')
        NOT NULL DEFAULT 'pending_payment'");
}

public function down(): void
{
    DB::table('orders')->where('status', 'shipped')->update(['status' => 'processing']);

    DB::statement("ALTER TABLE orders MODIFY status
        ENUM('pending_payment','pending_verification','processing','completed','cancelled')
        NOT NULL DEFAULT 'pending_payment'");

    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['customer_email', 'rejection_reason', 'shipping_courier', 'tracking_number', 'shipped_at']);
    });
}
};
