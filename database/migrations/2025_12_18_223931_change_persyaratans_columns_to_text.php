<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('persyaratans', function (Blueprint $table) {
            $table->text('prosedur')->nullable()->change();
            $table->text('mekanisme')->nullable()->change();
            $table->text('durasi')->nullable()->change();
            $table->text('biaya')->nullable()->change();
            $table->text('produk_layanan')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('persyaratans', function (Blueprint $table) {
            $table->string('prosedur')->nullable()->change();
            $table->string('mekanisme')->nullable()->change();
            $table->string('durasi')->nullable()->change();
            $table->string('biaya')->nullable()->change();
            $table->string('produk_layanan')->nullable()->change();
        });
    }
};
