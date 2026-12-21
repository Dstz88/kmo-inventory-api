<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('code', 30)->unique(); // Contoh: BK-0001
            $table->string('title');
            $table->string('author');
            $table->string('isbn', 30)->unique()->nullable();
            $table->unsignedInteger('pages')->nullable();
            $table->text('synopsis')->nullable();
            $table->enum('print_type', ['reguler', 'pod'])->default('reguler');
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('min_stock')->default(10);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['print_type', 'title']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
