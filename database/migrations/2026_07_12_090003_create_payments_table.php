<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscription_invoice_id')->constrained()->cascadeOnDelete();
            $table->string('gateway'); // sslcommerz | bkash
            $table->bigInteger('amount_paisa');
            $table->string('status')->default('initiated'); // initiated | completed | failed | refunded
            $table->string('trx_id')->nullable();
            $table->string('gateway_payment_id')->nullable();
            $table->jsonb('payload')->nullable();
            $table->timestamps();

            $table->unique(['gateway', 'trx_id']);
            $table->index(['tenant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
