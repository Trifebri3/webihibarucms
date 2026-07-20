<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publication_subprograms', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('program_id')->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();

            $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publication_subprograms');
    }
};
