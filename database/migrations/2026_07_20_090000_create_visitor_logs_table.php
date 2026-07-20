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
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable()->index();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->string('path')->nullable()->index();
            $table->string('referer')->nullable();
            $table->string('device_type')->nullable(); // Desktop, Mobile, Tablet
            $table->string('browser')->nullable(); // Chrome, Safari, Firefox, Edge, etc.
            $table->string('platform')->nullable(); // Windows, macOS, Linux, iOS, Android, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
    }
};
