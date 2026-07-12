<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courier_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('courier'); // steadfast | pathao | redx
            $table->string('label');
            $table->text('credentials'); // encrypted:array cast
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['tenant_id', 'courier', 'label']);
        });

        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('courier_account_id')->constrained()->restrictOnDelete();
            $table->string('courier');
            $table->string('status')->default('pending'); // pending | booked | in_transit | delivered | returned | cancelled | failed
            $table->string('consignment_id')->nullable();
            $table->string('tracking_id')->nullable();
            $table->string('courier_status')->nullable(); // raw courier-side status
            $table->bigInteger('delivery_fee_paisa')->nullable();
            $table->bigInteger('cod_amount_paisa')->default(0);
            $table->timestamp('cod_collected_at')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->string('error_message', 500)->nullable();
            $table->jsonb('meta')->nullable(); // courier-specific params (area ids, weight, raw responses)
            $table->timestamps();

            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'order_id']);
            $table->index(['courier', 'consignment_id']);
            $table->index(['courier', 'tracking_id']);
        });

        // Platform-wide coverage cache (not tenant-scoped).
        Schema::create('courier_areas', function (Blueprint $table) {
            $table->id();
            $table->string('courier');
            $table->string('type'); // city | zone | area
            $table->string('external_id');
            $table->string('name');
            $table->string('parent_external_id')->nullable();
            $table->jsonb('raw')->nullable();
            $table->timestamps();

            $table->unique(['courier', 'type', 'external_id']);
            $table->index(['courier', 'type', 'parent_external_id']);
            $table->index(['courier', 'type', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_areas');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('courier_accounts');
    }
};
