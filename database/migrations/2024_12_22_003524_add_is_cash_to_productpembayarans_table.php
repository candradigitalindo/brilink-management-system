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
        Schema::table('productpembayarans', function (Blueprint $table) {
            $table->string('is_cash')->default('N')->comment('N=Tidak Y=YA')->after('fee_admin');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('productpembayarans', function (Blueprint $table) {
            $table->dropColumn('is_cash');
        });
    }
};
