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
    Schema::create('gambar_paket', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('paket_id');

        $table->string('gambar');

        $table->timestamps();

        $table->foreign('paket_id')
            ->references('paket_id')
            ->on('paket_laundry')
            ->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::dropIfExists('gambar_paket');
}

};
