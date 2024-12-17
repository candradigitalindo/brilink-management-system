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
        Schema::create('lokets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('kode_loket');
            $table->string('nama_loket');
            $table->longText('alamat_loket')->nullable();
            $table->string('kota')->nullable();
            $table->bigInteger('saldo_cash')->default(0);
            $table->string('nomor_rekening_loket')->nullable();
            $table->string('bank_loket')->nullable();
            $table->bigInteger('saldo_rekening')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lokets');
    }
};
