<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('alliances', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->foreignId('founder_id')->constrained('users')->cascadeOnDelete();
            $table->text('motto')->nullable();
            $table->jsonb('doctrine')->nullable();
            $table->timestamps();
        });

        Schema::create('alliance_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alliance_id')->constrained('alliances')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role')->default('pilot');
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();
            $table->unique(['alliance_id', 'user_id']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('alliance_id')->nullable()->constrained('alliances')->nullOnDelete();
            $table->string('subject');
            $table->text('body');
            $table->boolean('is_system')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('event_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $table->string('type');
            $table->jsonb('payload');
            $table->timestamps();
            $table->index(['player_id', 'type']);
        });

        Schema::create('player_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->cascadeOnDelete();
            $table->string('type');
            $table->string('title');
            $table->text('body')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('research_projects', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('category');
            $table->unsignedInteger('tier');
            $table->unsignedInteger('cost');
            $table->unsignedInteger('duration');
            $table->jsonb('effects');
            $table->timestamps();
        });

        Schema::create('player_research', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('research_project_id')->constrained('research_projects')->cascadeOnDelete();
            $table->enum('status', ['in_progress', 'completed', 'queued'])->default('queued');
            $table->unsignedInteger('progress')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['player_id', 'research_project_id']);
        });

        Schema::create('combat_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->timestamp('occurred_at');
            $table->jsonb('attacker_snapshot');
            $table->jsonb('defender_snapshot');
            $table->jsonb('rounds');
            $table->jsonb('spoils')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('combat_reports');
        Schema::dropIfExists('player_research');
        Schema::dropIfExists('research_projects');
        Schema::dropIfExists('player_notifications');
        Schema::dropIfExists('event_logs');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('alliance_members');
        Schema::dropIfExists('alliances');
    }
};

