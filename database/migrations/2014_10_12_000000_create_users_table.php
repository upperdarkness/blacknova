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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('handle')->unique();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('timezone')->default('UTC');
            $table->string('preferred_language')->default('en');
            $table->unsignedInteger('home_sector_id')->nullable();
            $table->unsignedBigInteger('credits')->default(config('game.starting_credits'));
            $table->unsignedBigInteger('experience')->default(0);
            $table->unsignedInteger('level')->default(1);
            $table->integer('reputation')->default(0);
            $table->string('faction')->nullable();
            $table->jsonb('settings')->nullable();
            $table->timestamp('last_tick_processed_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
