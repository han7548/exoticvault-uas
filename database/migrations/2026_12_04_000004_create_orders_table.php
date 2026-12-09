<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('recipient_name');
            $table->string('recipient_phone', 30);
            $table->text('delivery_address');
            $table->string('city_area', 100);
            $table->enum('shipping_method', ['instant_courier', 'overnight_ons', 'store_pickup']);
            $table->decimal('total_amount', 14, 2);
            $table->string('payment_proof_path');
            $table->text('customer_notes')->nullable();
            $table->enum('status', [
                'pending_verification',
                'approved',
                'rejected',
                'shipped',
                'completed',
            ])->default('pending_verification');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
