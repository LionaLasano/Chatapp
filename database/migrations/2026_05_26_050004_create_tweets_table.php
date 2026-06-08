<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tweets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('tweets')->cascadeOnDelete();
            $table->text('content');
            $table->string('location')->nullable();
            $table->string('device')->nullable();
            $table->string('audience')->default('public');
            $table->string('reply_permission')->default('everyone');
            $table->boolean('is_quote')->default(false);
            $table->foreignId('quoted_tweet_id')->nullable()->constrained('tweets')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tweet_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('type');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('tweet_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'tweet_id']);
        });

        Schema::create('tweet_retweets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('retweet');
            $table->timestamps();
            $table->unique(['user_id', 'tweet_id']);
        });

        Schema::create('tweet_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'tweet_id']);
        });

        Schema::create('tweet_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('hashtags', function (Blueprint $table) {
            $table->id();
            $table->string('tag')->unique();
            $table->timestamps();
        });

        Schema::create('tweet_hashtags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('hashtag_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['tweet_id', 'hashtag_id']);
        });

        Schema::create('mentions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tweet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['tweet_id', 'user_id']);
        });

        Schema::create('circles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('circle_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('circle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['circle_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('circle_members');
        Schema::dropIfExists('circles');
        Schema::dropIfExists('mentions');
        Schema::dropIfExists('tweet_hashtags');
        Schema::dropIfExists('hashtags');
        Schema::dropIfExists('tweet_views');
        Schema::dropIfExists('tweet_bookmarks');
        Schema::dropIfExists('tweet_retweets');
        Schema::dropIfExists('tweet_likes');
        Schema::dropIfExists('tweet_media');
        Schema::dropIfExists('tweets');
    }
};
