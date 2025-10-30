<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shopify_stores', function (Blueprint $t) {
            $t->bigIncrements('id');

            // who owns this store (optional)
            $t->unsignedBigInteger('user_id')->nullable()->index();

            // store identity & auth (each user brings their own app/token)
            $t->string('shop')->unique();
            $t->string('access_token');
            $t->string('api_version')->default('2024-10');

            // state
            $t->boolean('enabled')->default(true);
            $t->json('scopes')->nullable();
            $t->timestamp('last_orders_sync_at')->nullable();

            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shopify_stores');
    }
};
