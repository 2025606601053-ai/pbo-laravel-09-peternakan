<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('staff')->after('password');
            }
        });

        Schema::create('barns', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->string('livestock_type', 30);
            $table->unsignedInteger('capacity');
            $table->timestamps();
        });

        Schema::create('livestock_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barn_id')->constrained('barns')->cascadeOnDelete();
            $table->string('tag_code', 30)->unique();
            $table->string('name', 100);
            $table->string('category', 30);
            $table->unsignedInteger('population_count');
            $table->decimal('initial_weight', 8, 2);
            $table->string('status', 30)->default('aktif');
            $table->timestamps();
        });

        Schema::create('feed_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('feed_name', 100);
            $table->string('feed_type', 50);
            $table->decimal('stock_kg', 10, 2);
            $table->decimal('unit_price', 12, 2);
            $table->timestamps();
        });

        Schema::create('feed_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livestock_record_id')->constrained('livestock_records')->cascadeOnDelete();
            $table->foreignId('feed_inventory_id')->constrained('feed_inventories')->restrictOnDelete();
            $table->date('scheduled_date');
            $table->decimal('amount_kg', 8, 2);
            $table->string('status', 20)->default('terjadwal');
            $table->timestamps();
        });

        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livestock_record_id')->constrained('livestock_records')->cascadeOnDelete();
            $table->string('vaccine_name', 100);
            $table->date('vaccination_date');
            $table->date('next_due_date')->nullable();
            $table->timestamps();
        });

        Schema::create('weight_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livestock_record_id')->constrained('livestock_records')->cascadeOnDelete();
            $table->date('recorded_date');
            $table->decimal('average_weight_kg', 8, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livestock_record_id')->constrained('livestock_records')->cascadeOnDelete();
            $table->date('harvest_date');
            $table->string('product_type', 40);
            $table->decimal('quantity', 10, 2);
            $table->string('unit', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvests');
        Schema::dropIfExists('weight_logs');
        Schema::dropIfExists('vaccinations');
        Schema::dropIfExists('feed_schedules');
        Schema::dropIfExists('feed_inventories');
        Schema::dropIfExists('livestock_records');
        Schema::dropIfExists('barns');

        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};