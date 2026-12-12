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
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex('invoices_owner_payout_status_index');
            $table->dropColumn([
                'owner_payout_amount',
                'owner_payout_status',
                'owner_payout_date',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('owner_payout_amount', 10, 2)->default(0);
            $table->string('owner_payout_status')->default('pending')->index();
            $table->date('owner_payout_date')->nullable();
        });
    }
};
