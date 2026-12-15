<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // gambar sekarang disimpan langsung di database (base64)
        Schema::table('campaigns', function (Blueprint $table) {
            $table->longText('gambar')->nullable()->change();
        });

        // hapus data lama, nanti diisi ulang oleh seeder
        DB::table('campaigns')->truncate();
    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->string('gambar')->nullable()->change();
        });
    }
};