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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('lease_id')->constrained('leases');
            $table->date('payment_date');
            $table->enum('payment_method', ['credit_card', 'bank_transfer', 'cash']);
            $table->decimal('amount', 8, 2);
            $table->enum('status', ['pending', 'completed', 'failed']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
