<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->json('colors')->nullable();
            $table->string('wallpaper_path')->nullable();
            $table->integer('font_size')->default(16);
            $table->integer('bubble_corner_radius')->default(12);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('chat_folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('chat_folder_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_folder_id')->constrained()->cascadeOnDelete();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('sticker_packs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_animated')->default(false);
            $table->timestamps();
        });

        Schema::create('stickers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sticker_pack_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('emoji')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        Schema::create('user_sticker_packs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sticker_pack_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('animated_emojis', function (Blueprint $table) {
            $table->id();
            $table->string('emoji')->unique();
            $table->string('animation_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animated_emojis');
        Schema::dropIfExists('user_sticker_packs');
        Schema::dropIfExists('stickers');
        Schema::dropIfExists('sticker_packs');
        Schema::dropIfExists('chat_folder_conversations');
        Schema::dropIfExists('chat_folders');
        Schema::dropIfExists('themes');
    }
};
