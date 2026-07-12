<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('warehouse_id')->constrained()->restrictOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('order_number');
            $table->string('channel')->default('manual'); // manual | woocommerce | shopify | api
            $table->string('external_ref')->nullable();
            $table->string('status')->default('pending');
            $table->string('payment_method')->default('cod'); // cod | prepaid
            $table->bigInteger('subtotal_paisa')->default(0);
            $table->bigInteger('delivery_charge_paisa')->default(0);
            $table->bigInteger('discount_paisa')->default(0);
            $table->bigInteger('total_paisa')->default(0);
            $table->bigInteger('cod_amount_paisa')->default(0);
            // Shipping snapshot (customer profile can change later).
            $table->string('ship_name');
            $table->string('ship_phone', 20);
            $table->string('ship_address')->nullable();
            $table->string('ship_city')->nullable();
            $table->string('ship_zone')->nullable();
            $table->string('ship_area')->nullable();
            $table->string('source_ip', 45)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'order_number']);
            $table->unique(['tenant_id', 'channel', 'external_ref']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'channel']);
            $table->index(['tenant_id', 'assignee_id']);
            $table->index(['tenant_id', 'customer_id']);
            $table->index(['tenant_id', 'created_at']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('sku')->nullable();
            $table->integer('quantity');
            $table->bigInteger('unit_price_paisa');
            $table->timestamps();

            $table->index(['tenant_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
