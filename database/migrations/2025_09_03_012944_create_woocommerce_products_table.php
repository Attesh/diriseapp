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
        Schema::create('woocommerce_products', function (Blueprint $table) {
            $table->id();

            $table->integer('userid');
            $table->integer('store_id');

            $table->integer('woocommerce_id');
            $table->string('name')->nullable();
            $table->string('slug')->nullable()->index();
            $table->string('permalink')->nullable();

            $table->dateTime('date_created')->nullable();
            $table->dateTime('date_modified')->nullable();

            $table->string('type', 50)->nullable();
            $table->string('status', 50)->nullable();
            $table->string('currency', 10)->nullable();

            $table->boolean('featured')->default(false);
            $table->string('catalog_visibility', 50)->nullable();

            $table->longText('description')->nullable();
            $table->longText('short_description')->nullable();

            $table->string('sku', 191)->nullable();

            $table->decimal('price', 15, 2)->nullable();
            $table->decimal('regular_price', 15, 2)->nullable();
            $table->decimal('sale_price', 15, 2)->nullable();

            $table->boolean('on_sale')->default(false);
            $table->boolean('purchasable')->nullable();
            $table->integer('total_sales')->default(0);

            $table->boolean('virtual')->default(false);
            $table->boolean('downloadable')->default(false);

            $table->integer('stock_quantity')->nullable();
            $table->string('stock_status', 50)->nullable();

            $table->string('weight', 50)->nullable();
            $table->boolean('shipping_required')->nullable();

            $table->integer('menu_order')->default(0);

            $table->json('categories')->nullable();
            $table->json('tags')->nullable();
            $table->json('images')->nullable();
            $table->json('attributes')->nullable();
            $table->json('meta_data')->nullable();

            $table->timestamps();

            $table->unique(['store_id', 'woocommerce_id']);
            $table->index(['userid', 'date_modified']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('woocommerce_products');
    }
};
