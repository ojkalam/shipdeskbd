<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('channel_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // woocommerce | shopify
            $table->string('label');
            $table->text('credentials'); // encrypted:array
            $table->jsonb('settings')->nullable(); // warehouse_id, push_stock, ...
            $table->string('status')->default('connected'); // connected | error | disabled
            $table->timestamp('last_synced_at')->nullable();
            $table->string('last_error', 500)->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'type', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('channel_connections');
    }
};
