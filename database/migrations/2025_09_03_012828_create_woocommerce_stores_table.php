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
        Schema::create('woocommerce_stores', function (Blueprint $table) {
            $table->id();
            $table->integer('userid');
            $table->string('store_url', 255);
            $table->string('consumer_key', 191);
            $table->string('consumer_secret', 191);
            $table->boolean('enabled')->default(true);
            $table->timestamp('last_products_sync_at')->nullable();
            $table->timestamp('last_orders_sync_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('woocommerce_stores');
    }
};
