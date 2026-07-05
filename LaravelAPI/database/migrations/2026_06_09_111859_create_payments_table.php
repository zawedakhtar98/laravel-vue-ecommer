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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id')->comment('order table primary id');
            $table->decimal('amount', 10, 2);
            $table->string('gateway_order_id')->nullable();
            $table->string('gateway_payment_id')->nullable();
            $table->string('currency')->default('INR');
            $table->enum('payment_mode', ['cod', 'UPI', 'online','card'])->nullable();
            $table->string('transaction_no', 100)->unique();
            $table->enum('status', ['created','pending', 'paid', 'failed', 'refund'])->default('pending');
            $table->json('meta')->nullable();
            $table->text('gateway_response')->nullable();
            $table->enum('gateway_type',['razorpay','stripe','phonepay'])->default('razorpay')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
