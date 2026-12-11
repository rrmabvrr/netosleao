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
        Schema::create('rental_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number')->unique();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedTinyInteger('due_day')->default(10);
            $table->decimal('rent_amount', 10, 2);
            $table->decimal('condo_amount', 10, 2)->default(0);
            $table->decimal('iptu_amount', 10, 2)->default(0);
            $table->decimal('admin_fee_percentage', 5, 2)->default(10.00);
            $table->string('guarantee_type')->default('deposit'); // deposit, guarantor, insurance, none
            $table->text('guarantee_details')->nullable();
            $table->string('status')->default('active'); // active, pending, finished, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_contracts');
    }
};
