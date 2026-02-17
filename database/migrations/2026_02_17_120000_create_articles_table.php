<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->string('featured_image')->nullable();
            $table->json('images')->nullable();
            $table->string('status')->default('draft'); // draft, generating, review, scheduled, published
            $table->string('category')->nullable();
            $table->json('tags')->nullable();
            $table->string('tone')->default('professional'); // professional, casual, academic, creative
            $table->integer('target_word_count')->default(1500);
            $table->integer('actual_word_count')->nullable();
            $table->string('publish_endpoint')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->float('ai_confidence')->nullable();
            $table->json('seo_data')->nullable(); // meta_title, meta_description, keywords
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
