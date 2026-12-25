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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('borrowing_code', 40)->unique();
            $table->foreignId('member_id')->constrained()->restrictOnDelete();
            $table->foreignId('book_copy_id')->constrained('book_copies')->restrictOnDelete();
            $table->foreignId('processed_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('reservation_id')->nullable()->constrained('book_reservations')->nullOnDelete();
            $table->dateTime('borrowed_at');
            $table->date('due_date')->index();
            $table->dateTime('returned_at')->nullable();
            $table->unsignedTinyInteger('extended_count')->default(0);
            $table->enum('return_condition', ['good', 'fair', 'damaged', 'lost'])->nullable();
            $table->enum('status', ['borrowed', 'returned', 'overdue', 'lost'])->default('borrowed');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['member_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
