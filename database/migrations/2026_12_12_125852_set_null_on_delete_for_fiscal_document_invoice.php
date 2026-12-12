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
        if (! Schema::hasTable('fiscal_documents')) {
            return;
        }

        Schema::table('fiscal_documents', function (Blueprint $table) {
            $table->dropForeign('fiscal_documents_source_invoice_id_foreign');
            $table->foreign('source_invoice_id', 'fiscal_documents_source_invoice_id_foreign')
                ->references('id')
                ->on('invoices')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('fiscal_documents')) {
            return;
        }

        Schema::table('fiscal_documents', function (Blueprint $table) {
            $table->dropForeign('fiscal_documents_source_invoice_id_foreign');
            $table->foreign('source_invoice_id', 'fiscal_documents_source_invoice_id_foreign')
                ->references('id')
                ->on('invoices')
                ->restrictOnDelete();
        });
    }
};
