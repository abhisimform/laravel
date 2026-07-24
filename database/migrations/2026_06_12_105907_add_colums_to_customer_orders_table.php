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
        Schema::table('customer_orders', function (Blueprint $table) {
            $table->renameColumn('customer_name', 'full_name');
            $table->renameColumn('customer_phone', 'mobile_number');
            $table->renameColumn('payment_reference', 'transaction_reference');
            $table->renameColumn('notes', 'internal_notes');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_orders', function (Blueprint $table) {
            //
        });
    }
};
