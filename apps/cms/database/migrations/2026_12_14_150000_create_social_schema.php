<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 32)->nullable()->unique();
            $table->string('bio', 320)->default('');
            $table->string('theme', 12)->default('dark');
            $table->boolean('founder')->default(false);
        });

        Schema::create('friendships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('low_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('high_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('accepted')->default(false);
            $table->timestamps();
            $table->unique(['low_id', 'high_id']);
        });
        Schema::create('blocks', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('blocked_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['user_id', 'blocked_id']);
        });
        Schema::create('communities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 64);
            $table->string('description', 320)->default('');
            $table->timestamps();
        });
        Schema::create('community_members', function (Blueprint $table) {
            $table->foreignId('community_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['community_id', 'user_id']);
        });
        Schema::create('community_invites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->constrained()->cascadeOnDelete();
            $table->string('digest', 64)->unique();
            $table->timestamp('expires_at');
        });
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('low_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('high_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('name', 64)->nullable();
            $table->timestamps();
            $table->unique(['low_id', 'high_id']);
            $table->unique(['community_id', 'name']);
        });
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->uuid('client_id');
            $table->text('body');
            $table->unsignedBigInteger('revision')->default(1);
            $table->boolean('deleted')->default(false);
            $table->timestamps();
            $table->unique(['conversation_id', 'author_id', 'client_id']);
            $table->index(['conversation_id', 'id']);
        });
        Schema::create('message_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('message_id')->constrained()->cascadeOnDelete();
            $table->index(['conversation_id', 'id']);
        });

    }

    public function down(): void
    {
        foreach (['message_events', 'messages', 'conversations', 'community_invites', 'community_members', 'communities', 'blocks', 'friendships'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'bio', 'theme', 'founder']);
        });
    }
};
