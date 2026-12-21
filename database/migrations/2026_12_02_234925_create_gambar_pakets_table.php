<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel gambar_paket sudah tersedia di database.
        // Tidak perlu membuat tabel baru.
    }

    public function down(): void
    {
        // Data gambar_paket tetap dipertahankan.
    }
};