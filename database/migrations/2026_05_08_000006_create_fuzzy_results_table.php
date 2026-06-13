<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fuzzy_results', function (Blueprint $table) {
            $table->id();
            $table->date('result_date');
            $table->foreignId('talent_id')->nullable()->constrained('talents')->nullOnDelete();
            $table->string('talent_name', 150)->nullable();
            $table->unsignedInteger('live_count')->default(0);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->unsignedBigInteger('total_gmv')->default(0);
            $table->unsignedInteger('total_items_sold')->default(0);
            $table->unsignedInteger('total_views')->default(0);
            $table->unsignedInteger('total_product_clicks')->default(0);
            $table->unsignedInteger('total_engagement')->default(0);
            $table->decimal('final_score', 6, 2)->default(0);
            $table->string('category', 40)->default('Kurang');
            $table->json('criteria_breakdown')->nullable();
            $table->timestamps();

            $table->unique(['result_date', 'talent_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fuzzy_results');
    }
};
