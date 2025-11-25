<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('x');
            $table->unsignedInteger('y');
            $table->unsignedInteger('z');
            $table->unsignedTinyInteger('security_level')->default(0);
            $table->boolean('has_starbase')->default(false);
            $table->jsonb('anomalies')->nullable();
            $table->timestamps();
            $table->unique(['x', 'y', 'z']);
        });

        Schema::create('wormholes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->foreignId('to_sector_id')->constrained('sectors')->cascadeOnDelete();
            $table->unsignedTinyInteger('stability')->default(100);
            $table->boolean('bidirectional')->default(true);
            $table->timestamps();
            $table->unique(['from_sector_id', 'to_sector_id']);
        });

        Schema::create('planets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sector_id')->constrained()->cascadeOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('type');
            $table->unsignedBigInteger('population')->default(0);
            $table->unsignedInteger('defense_rating')->default(0);
            $table->unsignedInteger('production_rate')->default(0);
            $table->jsonb('resources')->nullable();
            $table->jsonb('queue')->nullable();
            $table->timestamps();
        });

        Schema::create('ship_blueprints', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('class');
            $table->unsignedInteger('hull');
            $table->unsignedInteger('shields');
            $table->unsignedInteger('attack');
            $table->unsignedInteger('defense');
            $table->unsignedInteger('cargo');
            $table->unsignedInteger('fuel');
            $table->unsignedInteger('crew');
            $table->unsignedInteger('build_time');
            $table->unsignedInteger('build_cost');
            $table->jsonb('abilities')->nullable();
            $table->timestamps();
        });

        Schema::create('ship_upgrades', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slot');
            $table->unsignedInteger('cost');
            $table->jsonb('effects');
            $table->timestamps();
        });

        Schema::create('ships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('blueprint_id')->constrained('ship_blueprints')->cascadeOnDelete();
            $table->foreignId('sector_id')->nullable()->constrained('sectors')->nullOnDelete();
            $table->string('name');
            $table->enum('status', ['idle', 'traveling', 'in_combat', 'destroyed', 'repairing'])->default('idle');
            $table->unsignedInteger('current_hull');
            $table->unsignedInteger('current_shields');
            $table->unsignedInteger('current_fuel');
            $table->jsonb('manifest')->nullable();
            $table->jsonb('applied_upgrades')->nullable();
            $table->timestamp('last_order_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ship_upgrade_ship', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ship_id')->constrained('ships')->cascadeOnDelete();
            $table->foreignId('ship_upgrade_id')->constrained('ship_upgrades')->cascadeOnDelete();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->unique(['ship_id', 'ship_upgrade_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ship_upgrade_ship');
        Schema::dropIfExists('ships');
        Schema::dropIfExists('ship_upgrades');
        Schema::dropIfExists('ship_blueprints');
        Schema::dropIfExists('planets');
        Schema::dropIfExists('wormholes');
        Schema::dropIfExists('sectors');
    }
};

