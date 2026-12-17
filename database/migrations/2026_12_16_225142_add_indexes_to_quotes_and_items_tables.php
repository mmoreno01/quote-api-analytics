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
        Schema::table('quotes', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_quotes_estatus_created_at');
            $table->index('folio', 'idx_quotes_folio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotes_and_items_tables', function (Blueprint $table) {
            $table->index(['quote_id', 'product_id'], 'idx_quote_items_items_quote_product');
        });
    }
};
