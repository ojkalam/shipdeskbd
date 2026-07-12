<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ip_blocks', function (Blueprint $table) {
            $table->id();
            // Null tenant_id = platform-wide block.
            $table->foreignId('tenant_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('ip', 45);
            $table->string('reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tenant_id', 'ip']);
            $table->index('ip');
        });

        // Platform-wide phone risk cache (couriers/checkers are tenant-agnostic).
        Schema::create('phone_risk_cache', function (Blueprint $table) {
            $table->id();
            $table->string('phone', 20)->unique();
            $table->integer('total_parcels')->default(0);
            $table->integer('delivered')->default(0);
            $table->integer('returned')->default(0);
            $table->jsonb('raw')->nullable();
            $table->timestamp('fetched_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_risk_cache');
        Schema::dropIfExists('ip_blocks');
    }
};
