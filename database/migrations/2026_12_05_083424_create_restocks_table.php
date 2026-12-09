<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel restocks: catatan barang masuk dari supplier (T3).
        Schema::create('restocks', function (Blueprint $table) {
            $table->id();
            // FK pakai restrict biar data yang sudah dipakai nggak bisa dihapus sembarangan.
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('restrict');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('received_by')->constrained('users')->onDelete('restrict');
            $table->unsignedInteger('qty_added');
            $table->decimal('unit_cost', 12, 2);
            $table->text('batch_notes')->nullable();
            // Kalau tanggal tidak diisi, database pakai waktu sekarang.
            $table->timestamp('restocked_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restocks');
    }
};
