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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('url')->unique();
            $table->text('summary')->nullable();
            $table->longText('content')->nullable();
            $table->string('source');
            $table->string('author')->nullable();
            $table->string('category')->nullable();
            $table->string('language', 10)->default('en');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scraped_at')->useCurrent();
            $table->json('meta')->nullable();
            $table->json('multimedia')->nullable();
            $table->timestamps();

            $table->index('published_at');
            $table->index('category');
            $table->index('language');
            $table->index('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
