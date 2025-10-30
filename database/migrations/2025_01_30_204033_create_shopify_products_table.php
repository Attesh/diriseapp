<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shopify_products', function (Blueprint $t) {
            $t->bigIncrements('id');

            $t->integer('userid');

            // product belongs to a store
            $t->foreignId('store_id')->constrained('shopify_stores')->cascadeOnDelete();

            // Shopify identifiers
            $t->unsignedBigInteger('shopify_product_id');
            $t->unique(['store_id', 'shopify_product_id']); // robust across multiple stores

            // core
            $t->string('title')->nullable();
            $t->string('handle')->nullable()->index();
            $t->string('vendor')->nullable();
            $t->string('product_type')->nullable();
            $t->boolean('published')->default(true);
            $t->text('tags')->nullable();

            // rich blobs
            $t->json('images')->nullable();      // array of images
            $t->json('variants')->nullable();    // array of variants
            $t->json('seo')->nullable();         // {title, description}
            $t->integer('total_inventory')->default(0);
            $t->json('raw')->nullable();         // full source snapshot

            // Shopify timestamps
            $t->timestamp('shopify_created_at')->nullable();
            $t->timestamp('shopify_updated_at')->nullable();

            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_products');
    }
};
