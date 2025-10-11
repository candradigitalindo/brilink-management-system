<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('transaction_type', 20)->default('transfer')->after('is_cash')
                  ->comment('Type: transfer, payment');
            $table->string('status', 20)->default('success')->after('transaction_type')
                  ->comment('Status: pending, success, failed');
            
            // Add index for better query performance
            $table->index(['transaction_type', 'status']);
            $table->index(['kode_loket', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['transaction_type', 'status']);
            $table->dropIndex(['kode_loket', 'created_at']);
            $table->dropColumn(['transaction_type', 'status']);
        });
    }
};
