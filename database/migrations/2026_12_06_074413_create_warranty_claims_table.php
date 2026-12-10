<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranty_claims', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_item_id')->index();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('issue_type', 100); // misal: doa, injury, wrong_item, damaged_item
            $table->string('proof_path');
            $table->text('description');
            $table->string('claim_status', 30)->default('pending'); // pending, approved_refund, replacement_sent, rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admin_response')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            if (Schema::hasTable('order_items')) {
                $table->foreign('order_item_id')
                    ->references('id')
                    ->on('order_items')
                    ->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranty_claims');
    }
};