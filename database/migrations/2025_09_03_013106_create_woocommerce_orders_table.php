<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('woocommerce_orders', function (Blueprint $table) {
            $table->id();

            $table->integer('userid');
            $table->integer('store_id');

            $table->integer('woocommerce_id');

            $table->string('order_number', 100)->nullable();
            $table->string('order_key', 191)->nullable();
            $table->string('status', 50)->default('pending');
            $table->string('currency', 10)->nullable();

            $table->dateTime('date_created')->nullable();
            $table->dateTime('date_modified')->nullable();

            $table->decimal('discount_total', 15, 2)->nullable();
            $table->decimal('shipping_total', 15, 2)->nullable();
            $table->decimal('cart_tax', 15, 2)->nullable();
            $table->decimal('total', 15, 2)->nullable();
            $table->decimal('total_tax', 15, 2)->nullable();

            $table->boolean('prices_include_tax')->nullable();

            $table->string('payment_method', 191)->nullable();
            $table->string('payment_method_title', 191)->nullable();

            $table->dateTime('date_paid')->nullable();
            $table->dateTime('date_completed')->nullable();

            $table->json('billing')->nullable();
            $table->json('shipping')->nullable();
            $table->json('line_items')->nullable();
            $table->json('tax_lines')->nullable();
            $table->json('shipping_lines')->nullable();
            $table->json('meta_data')->nullable();

            // Dirise Delivery Syste
            $table->string('delivery_status')->default('pending')->nullable();
            $table->string('tracking_code')->nullable();
            $table->string('driver_id')->nullable();
            $table->string('last_lat')->nullable();
            $table->string('last_lng')->nullable();
            $table->string('last_location_at')->nullable();
            $table->string('dest_lat')->nullable();
            $table->string('dest_lng')->nullable();

            $table->timestamps();

            $table->unique(['store_id', 'woocommerce_id']);
            $table->index(['userid', 'date_created']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('woocommerce_orders');
    }
};
