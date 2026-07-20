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
        Schema::table('berita', function (Blueprint $table) {
            $table->string('judul_en')->nullable()->after('judul');
            $table->text('isi_berita_en')->nullable()->after('isi_berita');
            $table->text('ringkasan_berita_en')->nullable()->after('ringkasan_berita');
        });

        Schema::table('other_publications', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->text('description_en')->nullable()->after('description');
            $table->longText('content_en')->nullable()->after('content');
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->string('nama_en')->nullable()->after('nama');
            $table->text('deskripsi_en')->nullable()->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('berita', function (Blueprint $table) {
            $table->dropColumn(['judul_en', 'isi_berita_en', 'ringkasan_berita_en']);
        });

        Schema::table('other_publications', function (Blueprint $table) {
            $table->dropColumn(['title_en', 'description_en', 'content_en']);
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn(['nama_en', 'deskripsi_en']);
        });
    }
};
