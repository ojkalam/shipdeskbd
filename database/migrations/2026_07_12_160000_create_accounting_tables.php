<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('delivered_at')->nullable()->after('approved_at');
            $table->index(['tenant_id', 'delivered_at']);
        });

        Schema::create('cod_settlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('courier_account_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference');
            $table->date('payout_date');
            $table->bigInteger('payout_amount_paisa');
            $table->bigInteger('expected_amount_paisa');
            $table->bigInteger('variance_paisa'); // payout − expected
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tenant_id', 'reference']);
        });

        Schema::create('cod_settlement_shipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cod_settlement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shipment_id')->constrained()->cascadeOnDelete();

            // A shipment can only ever be settled once.
            $table->unique('shipment_id');
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('category');
            $table->string('channel')->nullable(); // manual | woocommerce | shopify | api | null = general
            $table->bigInteger('amount_paisa');
            $table->date('spent_on');
            $table->string('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['tenant_id', 'spent_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('cod_settlement_shipment');
        Schema::dropIfExists('cod_settlements');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'delivered_at']);
            $table->dropColumn('delivered_at');
        });
    }
};
