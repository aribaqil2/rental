<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('car_id')->nullable()->constrained()->nullOnDelete();
            $table->string('booking_code')->nullable()->unique();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            $table->dateTime('pickup_at')->nullable();
            $table->dateTime('return_at')->nullable();
            $table->dateTime('returned_at')->nullable();
            $table->unsignedInteger('duration_days')->default(0);
            $table->unsignedBigInteger('price_per_day')->default(0);
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('deposit')->default(0);
            $table->unsignedBigInteger('total')->default(0);
            $table->unsignedBigInteger('late_fee')->default(0);
            $table->unsignedBigInteger('deposit_refunded')->default(0);
            $table->string('status')->default('pending');
            $table->text('notes')->nullable();
            $table->string('ktp_path')->nullable();
            $table->string('sim_path')->nullable();
            $table->index(['car_id', 'status', 'pickup_at', 'return_at'], 'orders_car_status_dates_idx');
            $table->index(['user_id', 'status']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('method');
            $table->unsignedBigInteger('amount');
            $table->string('status')->default('pending');
            $table->string('proof_path')->nullable();
            $table->string('reference')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();
            $table->index(['order_id', 'status']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('payments');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropConstrainedForeignId('car_id');
            $table->dropColumn([
                'booking_code', 'customer_name', 'customer_phone', 'customer_address',
                'pickup_at', 'return_at', 'returned_at', 'duration_days', 'price_per_day',
                'subtotal', 'deposit', 'total', 'late_fee', 'deposit_refunded', 'status',
                'notes', 'ktp_path', 'sim_path',
            ]);
        });
    }
};
