<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('courier_id')->constrained('users')->restrictOnDelete();
            $table->string('vehicle_type', 100);
            $table->text('handling_notes')->nullable();
            $table->string('delivery_status', 30)->default('assigned'); // assigned, picked_up, in_transit, delivered
            $table->string('recipient_received_by')->nullable();
            $table->string('delivery_proof_path')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            if (Schema::hasTable('orders')) {
                $table->foreign('order_id')
                    ->references('id')
                    ->on('orders')
                    ->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};