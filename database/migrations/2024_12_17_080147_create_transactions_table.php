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
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kode_transaksi');
            $table->string('nama_produk');
            $table->bigInteger('nominal');
            $table->bigInteger('fee_admin');
            $table->bigInteger('total');
            $table->string('bank_asal')->nullable();
            $table->string('bank_tujuan')->nullable();
            $table->string('kode_pelanggan')->nullable();
            $table->string('nama_pelanggan')->nullable();
            $table->string('nama_petugas');
            $table->string('kode_loket');
            $table->string('nama_loket');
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
        Schema::dropIfExists('transactions');
    }
};
