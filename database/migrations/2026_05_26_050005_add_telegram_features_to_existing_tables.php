<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('bio')->nullable()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->boolean('forwarded_link_restriction')->default(false)->after('remember_token');
            $table->string('status_emoji')->nullable()->after('last_seen_at');
            $table->timestamp('status_expires_at')->nullable()->after('status_emoji');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->string('chat_type')->default('private')->after('type');
            $table->boolean('is_secret')->default(false)->after('name');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->timestamp('unsent_at')->nullable()->after('edited_at');
            $table->boolean('is_forwarded')->default(false)->after('message');
            $table->boolean('disable_profile_link')->default(false)->after('is_forwarded');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bio', 'phone', 'forwarded_link_restriction', 'status_emoji', 'status_expires_at']);
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['chat_type', 'is_secret']);
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['unsent_at', 'is_forwarded', 'disable_profile_link']);
        });
    }
};
