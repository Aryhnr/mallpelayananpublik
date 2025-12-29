<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kontens', function (Blueprint $table) {

            /*
             |--------------------------------------------------
             | 1. HAPUS UNIQUE INDEX PADA `key`
             |--------------------------------------------------
             | default Laravel: kontens_key_unique
             | tapi kita cek aman dengan try-catch
             */
            try {
                $table->dropUnique('kontens_key_unique');
            } catch (\Throwable $e) {
                // index sudah tidak ada → aman
            }

            /*
             |--------------------------------------------------
             | 2. TAMBAH KOLOM BARU (NULLABLE = AMAN)
             |--------------------------------------------------
             */
            if (!Schema::hasColumn('kontens', 'title')) {
                $table->string('title')->nullable()->after('key');
            }

            if (!Schema::hasColumn('kontens', 'image')) {
                $table->string('image')->nullable()->after('title');
            }

            if (!Schema::hasColumn('kontens', 'position')) {
                $table->integer('position')->default(1)->after('image');
            }

            if (!Schema::hasColumn('kontens', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('position');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kontens', function (Blueprint $table) {

            // rollback aman
            if (Schema::hasColumn('kontens', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (Schema::hasColumn('kontens', 'position')) {
                $table->dropColumn('position');
            }

            if (Schema::hasColumn('kontens', 'image')) {
                $table->dropColumn('image');
            }

            if (Schema::hasColumn('kontens', 'title')) {
                $table->dropColumn('title');
            }

            // kembalikan unique key
            $table->unique('key');
        });
    }
};
