<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `berita` MODIFY COLUMN `kategori` VARCHAR(100) NOT NULL");
        DB::statement("ALTER TABLE `speaker` MODIFY COLUMN `kategori` VARCHAR(100) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `berita` MODIFY COLUMN `kategori` ENUM('GROW', 'SUAR', 'CIVIC', 'GLI', 'Ekososlab', 'Blog', 'Kotak Suara Lingkungan', 'After Class Report', 'You Rings') NOT NULL");
        DB::statement("ALTER TABLE `speaker` MODIFY COLUMN `kategori` ENUM('GLI', 'CIVIC', 'Ekososlab', 'GreenPil', 'GYM', 'JPH', 'You Rings') NOT NULL");
    }
};
