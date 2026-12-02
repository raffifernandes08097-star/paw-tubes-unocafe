<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->unsignedBigInteger('ingredient_id')->nullable()->index();
            if (Schema::hasTable('ingredients')) {
                $table->foreign('ingredient_id')
                    ->references('id')
                    ->on('ingredients')
                    ->nullOnDelete();
            }
            $table->string('title');    
            $table->decimal('amount', 12, 2);
            $table->decimal('restock_qty', 12, 3)->nullable();
            $table->date('expense_date');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['branch_id', 'expense_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};