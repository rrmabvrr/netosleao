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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_contract_id')->constrained('rental_contracts')->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->string('reference_month', 7); // ex: '2026-11'
            $table->date('due_date')->index();
            $table->decimal('rent_amount', 10, 2);
            $table->decimal('condo_amount', 10, 2)->default(0);
            $table->decimal('iptu_amount', 10, 2)->default(0);
            $table->decimal('other_fees', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('late_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->nullable(); // pix, bank_slip, transfer, credit_card, cash
            $table->string('status')->default('pending')->index(); // pending, paid, overdue, cancelled

            // Payout to owner
            $table->decimal('owner_payout_amount', 10, 2)->default(0);
            $table->string('owner_payout_status')->default('pending')->index(); // pending, paid
            $table->date('owner_payout_date')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
