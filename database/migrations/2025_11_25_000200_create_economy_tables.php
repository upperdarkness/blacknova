<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('commodities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('symbol', 8)->unique();
            $table->unsignedInteger('base_price');
            $table->unsignedSmallInteger('volatility')->default(10);
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('market_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->foreignId('commodity_id')->constrained('commodities')->cascadeOnDelete();
            $table->enum('type', ['buy', 'sell']);
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('price');
            $table->unsignedInteger('filled_quantity')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['commodity_id', 'type', 'is_active']);
        });

        Schema::create('trade_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ship_id')->nullable()->constrained('ships')->nullOnDelete();
            $table->foreignId('origin_sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->foreignId('destination_sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->foreignId('commodity_id')->constrained('commodities')->cascadeOnDelete();
            $table->unsignedInteger('batch_size');
            $table->unsignedTinyInteger('priority')->default(3);
            $table->boolean('auto_sell')->default(true);
            $table->timestamp('last_executed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('cargo_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ship_id')->constrained('ships')->cascadeOnDelete();
            $table->foreignId('commodity_id')->constrained('commodities')->cascadeOnDelete();
            $table->foreignId('sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->enum('direction', ['load', 'unload']);
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('price')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargo_transactions');
        Schema::dropIfExists('trade_routes');
        Schema::dropIfExists('market_orders');
        Schema::dropIfExists('commodities');
    }
};

