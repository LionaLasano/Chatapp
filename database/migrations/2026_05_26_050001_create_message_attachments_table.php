<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('message_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');
            $table->string('type')->default('file');
            $table->timestamps();
        });

        Schema::create('secret_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('initiator_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained('users')->cascadeOnDelete();
            $table->string('encryption_key')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('self_destruct_timer')->default(0);
            $table->boolean('anti_screenshot')->default(false);
            $table->boolean('anti_forward')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('saved_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('savable');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_messages');
        Schema::dropIfExists('secret_chats');
        Schema::dropIfExists('message_attachments');
    }
};
