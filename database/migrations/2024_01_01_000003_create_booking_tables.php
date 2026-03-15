<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 10)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            $table->date('check_in');
            $table->date('check_out');

            $table->string('guest_name', 100);
            $table->string('guest_phone', 20);
            $table->string('guest_address', 200)->nullable();

            $table->boolean('arrival')->default(false);
            $table->boolean('refund')->default(false);
            $table->string('booking_status', 50)->default('pending');
            $table->string('room_number', 100)->nullable();

            // Transaction
            $table->string('order_id', 150)->nullable();
            $table->string('trans_id', 200)->nullable();
            $table->integer('trans_amt')->nullable();
            $table->string('trans_status', 50)->default('pending');
            $table->string('trans_resp_msg', 200)->nullable();

            $table->boolean('rate_review')->default(false);
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('room_name', 150);
            $table->integer('price_per_night');
            $table->integer('nights');
            $table->integer('total_pay');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('rating');
            $table->text('review');
            $table->boolean('seen')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('booking_details');
        Schema::dropIfExists('bookings');
    }
};
