
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->increments('transaksi_id');

            $table->unsignedInteger('pelanggan_id');
            $table->unsignedInteger('paket_id');

            $table->string('no_transaksi', 30)->unique();
            $table->string('email_pelanggan');
            $table->date('tanggal_masuk');
            $table->decimal('berat_aktual', 5, 2);
            $table->decimal('total_harga', 12, 2);

            $table->string('status_laundry')->default('Diproses');
            $table->string('status_pembayaran')->default('Belum Lunas');

            $table->timestamps();

            $table->foreign('pelanggan_id')
                ->references('pelanggan_id')
                ->on('pelanggan')
                ->restrictOnDelete();

            $table->foreign('paket_id')
                ->references('paket_id')
                ->on('paket_laundry')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
