<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shopify_orders', function (Blueprint $t) {
            $t->bigIncrements('id');

            $t->integer('userid');

            // order belongs to a store
            $t->foreignId('store_id')->constrained('shopify_stores')->cascadeOnDelete();

            // Shopify identifiers
            $t->unsignedBigInteger('shopify_order_id');
            $t->unique(['store_id', 'shopify_order_id']);

            // basics
            $t->string('name')->index();
            $t->string('email')->nullable();
            $t->string('phone')->nullable();

            // statuses & delivery status
            $t->string('financial_status')->nullable();
            $t->string('fulfillment_status')->nullable();
            $t->boolean('cancelled')->default(false);
            $t->string('cancel_reason')->nullable();
            $t->boolean('fully_paid')->default(false)->index();
            $t->boolean('fulfillable')->default(false)->index();

            // money
            $t->string('currency_code', 8)->nullable();
            $t->decimal('total_price', 12, 2)->default(0);
            $t->decimal('subtotal_price', 12, 2)->default(0);
            $t->decimal('total_tax', 12, 2)->default(0);
            $t->decimal('total_discounts', 12, 2)->default(0);
            $t->decimal('total_received', 12, 2)->default(0);
            $t->decimal('total_refunded', 12, 2)->default(0);

            // misc
            $t->text('tags')->nullable();
            $t->text('note')->nullable();

            // rich blobs (keep schema simple)
            $t->json('customer')->nullable();
            $t->json('billing_address')->nullable();
            $t->json('shipping_address')->nullable();
            $t->json('line_items')->nullable();     // array of items
            $t->json('fulfillments')->nullable();   // array of fulfillments
            $t->json('transactions')->nullable();   // array of transactions
            $t->json('raw')->nullable();            // full Shopify payload snapshot

            // Shopify timestamps
            $t->timestamp('shopify_created_at')->nullable();
            $t->timestamp('shopify_processed_at')->nullable();
            $t->timestamp('shopify_updated_at')->nullable();

            // handy index for delta syncs
            $t->index(['store_id', 'shopify_updated_at']);

            // Dirise Delivery Syste
            $t->string('delivery_status')->default('pending')->nullable();
            $t->string('tracking_code')->nullable();
            $t->string('driver_id')->nullable();
            $t->string('last_lat')->nullable();
            $t->string('last_lng')->nullable();
            $t->string('last_location_at')->nullable();
            $t->string('dest_lat')->nullable();
            $t->string('dest_lng')->nullable();

            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_orders');
    }
};
