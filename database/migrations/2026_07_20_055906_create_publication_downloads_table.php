<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publication_downloads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('publication_id');
            $table->string('name');
            $table->string('email');
            $table->string('institution')->nullable();
            $table->text('purpose')->nullable();
            $table->timestamps();

            $table->foreign('publication_id')->references('id')->on('other_publications')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_downloads');
    }
};
