<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_code', 30)->unique(); // Contoh: TM-2611-001
            $table->string('delivery_note_number', 50);   // No. Surat Jalan
            $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->string('source');                     // Nama percetakan / penerbit
            $table->date('received_date');
            $table->unsignedInteger('expected_qty');      // Jumlah di surat jalan
            $table->unsignedInteger('physical_qty');      // Jumlah hitung fisik
            $table->integer('discrepancy')->default(0);   // physical_qty - expected_qty
            $table->unsignedInteger('promo_bonus_qty')->default(0);
            $table->enum('status', ['pending', 'received', 'mismatch'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_receipts');
    }
};
