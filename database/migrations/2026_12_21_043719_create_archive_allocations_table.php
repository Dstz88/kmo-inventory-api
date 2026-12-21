<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archive_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
            $table->foreignId('stock_receipt_id')->nullable()->constrained('stock_receipts')->nullOnDelete();
            $table->unsignedTinyInteger('internal_qty')->default(1);  // Wajib 1 eksemplar
            $table->unsignedTinyInteger('perpusnas_qty')->default(3); // Wajib 3 eksemplar
            $table->enum('status', ['allocated', 'handed_over'])->default('allocated');
            $table->foreignId('handed_over_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handed_over_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archive_allocations');
    }
};
