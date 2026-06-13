<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('live_schedule_id')->nullable()->constrained('live_schedules')->nullOnDelete();
            $table->foreignId('talent_id')->nullable()->constrained('talents')->nullOnDelete();
            $table->string('talent_name', 150)->nullable();
            $table->string('livestream_title', 190);
            $table->dateTime('start_time');
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->unsignedBigInteger('attributed_gmv')->default(0);
            $table->unsignedInteger('attributed_items_sold')->default(0);
            $table->unsignedInteger('customers')->default(0);
            $table->unsignedInteger('attributed_orders')->default(0);
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('live_impressions')->default(0);
            $table->unsignedBigInteger('gmv_per_hour')->default(0);
            $table->decimal('ctr', 10, 6)->default(0);
            $table->decimal('live_ctr', 10, 6)->default(0);
            $table->decimal('sku_order_rate', 10, 6)->default(0);
            $table->unsignedInteger('product_clicks')->default(0);
            $table->unsignedInteger('product_impressions')->default(0);
            $table->unsignedInteger('new_followers')->default(0);
            $table->unsignedInteger('likes')->default(0);
            $table->unsignedInteger('comments')->default(0);
            $table->unsignedInteger('shares')->default(0);
            $table->decimal('score', 6, 2)->default(0);
            $table->string('category', 40)->default('Kurang');
            $table->string('import_period', 80)->nullable();
            $table->string('source_file', 190)->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamps();

            $table->unique(['livestream_title', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
