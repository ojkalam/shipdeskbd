<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Order-list phone search + duplicate-order detection.
            $table->index(['tenant_id', 'ship_phone']);
        });

        Schema::table('shipments', function (Blueprint $table) {
            // Delivery-partner filter joins on courier.
            $table->index(['tenant_id', 'courier']);
        });

        Schema::table('customers', function (Blueprint $table) {
            // Customer search by phone prefix.
            $table->index(['tenant_id', 'phone']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'ship_phone']);
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'courier']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'phone']);
        });
    }
};
