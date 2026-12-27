<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Perbaikan produksi: kolom teks terlalu sempit (string(255)) menyebabkan
 * SQLSTATE[22001] "Data too long" saat menyimpan artikel HTML panjang.
 *
 * - blogs.content   -> longText  (artikel HTML penuh; akar masalah produksi)
 * - blogs.description, experiences.description, education.description,
 *   contacts.message -> text
 *
 * Reversible (down() mengembalikan ke string(255)) — JANGAN migrate:fresh.
 * Tidak menyentuh users.about / services.description karena sudah text.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->longText('content')->change();
            $table->text('description')->change();
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->text('description')->change();
        });

        Schema::table('education', function (Blueprint $table) {
            $table->text('description')->change();
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->text('message')->change();
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('content')->change();
            $table->string('description')->change();
        });

        Schema::table('experiences', function (Blueprint $table) {
            $table->string('description')->change();
        });

        Schema::table('education', function (Blueprint $table) {
            $table->string('description')->change();
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->string('message')->change();
        });
    }
};
