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
            $table->string('shipment_code', 30)->unique(); // Contoh: TK-2611-001
            $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('shipped_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('destination');
            $table->unsignedInteger('qty');
            $table->unsignedInteger('promo_bonus_qty')->default(0);
            $table->date('shipment_date');
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->enum('status', ['hold', 'ready', 'shipped'])->default('hold');
            $table->string('tracking_number', 100)->nullable();
            $table->boolean('check_title')->default(false);
            $table->boolean('check_qty')->default(false);
            $table->boolean('check_condition')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'payment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
