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
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('asaas_customer_id', 50)->nullable()->unique();
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->string('asaas_payment_id', 50)->nullable()->unique();
            $table->string('bank_slip_url', 2048)->nullable();
            $table->decimal('asaas_billed_amount', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropUnique(['asaas_payment_id']);
            $table->dropColumn(['asaas_payment_id', 'bank_slip_url', 'asaas_billed_amount']);
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropUnique(['asaas_customer_id']);
            $table->dropColumn('asaas_customer_id');
        });
    }
};
