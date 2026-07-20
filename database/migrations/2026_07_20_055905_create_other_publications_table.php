<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('other_publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->string('banner');
            $table->string('pdf_file')->nullable();
            
            $table->unsignedBigInteger('type_id');
            $table->unsignedInteger('program_id')->nullable();
            $table->unsignedBigInteger('subprogram_id')->nullable();
            
            $table->integer('year');
            $table->string('author')->nullable();
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->integer('views')->default(0);
            $table->integer('downloads')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('type_id')->references('id')->on('publication_types')->onDelete('cascade');
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('set null');
            $table->foreign('subprogram_id')->references('id')->on('publication_subprograms')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('other_publications');
    }
};
