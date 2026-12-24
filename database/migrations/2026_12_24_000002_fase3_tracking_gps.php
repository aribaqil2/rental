<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('cars', 'gps_token_hash')) {
            Schema::table('cars', function (Blueprint $table) {
                $table->string('gps_token_hash', 64)->nullable()->index();
                $table->timestamp('gps_token_created_at')->nullable();
            });
        }

        if (! Schema::hasTable('vehicle_locations')) {
            Schema::create('vehicle_locations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('car_id')->constrained()->cascadeOnDelete();
                $table->decimal('latitude', 10, 7);
                $table->decimal('longitude', 10, 7);
                $table->decimal('speed', 6, 2)->nullable(); // km/jam
                $table->decimal('heading', 6, 2)->nullable(); // derajat 0-360
                $table->decimal('accuracy', 8, 2)->nullable(); // meter
                $table->string('source', 20)->default('gps_tracker');
                $table->timestamp('recorded_at');
                $table->timestamps();
                $table->index(['car_id', 'recorded_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_locations');

        if (Schema::hasColumn('cars', 'gps_token_hash')) {
            Schema::table('cars', function (Blueprint $table) {
                $table->dropColumn(['gps_token_hash', 'gps_token_created_at']);
            });
        }
    }
};
