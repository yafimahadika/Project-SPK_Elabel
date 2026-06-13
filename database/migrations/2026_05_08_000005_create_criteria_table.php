<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->string('source_column', 120);
            $table->enum('type', ['benefit', 'cost'])->default('benefit');
            $table->decimal('weight', 5, 2)->default(0);
            $table->decimal('low_min', 15, 2)->default(0);
            $table->decimal('low_max', 15, 2)->default(0);
            $table->decimal('medium_min', 15, 2)->default(0);
            $table->decimal('medium_max', 15, 2)->default(0);
            $table->decimal('high_min', 15, 2)->default(0);
            $table->decimal('high_max', 15, 2)->default(0);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        DB::table('criteria')->insert([
            [
                'code' => 'C1',
                'name' => 'GMV Per Hour',
                'source_column' => 'GMV Per Hour',
                'type' => 'benefit',
                'weight' => 30,
                'low_min' => 0,
                'low_max' => 50000,
                'medium_min' => 50001,
                'medium_max' => 150000,
                'high_min' => 150001,
                'high_max' => 999999999,
                'status' => 'aktif',
                'description' => 'Mengukur pendapatan per jam live. Semakin besar semakin baik.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C2',
                'name' => 'Item Terjual',
                'source_column' => 'Attributed items sold',
                'type' => 'benefit',
                'weight' => 20,
                'low_min' => 0,
                'low_max' => 2,
                'medium_min' => 3,
                'medium_max' => 8,
                'high_min' => 9,
                'high_max' => 999999999,
                'status' => 'aktif',
                'description' => 'Jumlah produk yang terjual dari live.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C3',
                'name' => 'Views',
                'source_column' => 'Views',
                'type' => 'benefit',
                'weight' => 15,
                'low_min' => 0,
                'low_max' => 1000,
                'medium_min' => 1001,
                'medium_max' => 3000,
                'high_min' => 3001,
                'high_max' => 999999999,
                'status' => 'aktif',
                'description' => 'Jumlah penonton live.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C4',
                'name' => 'Product Clicks',
                'source_column' => 'Product clicks',
                'type' => 'benefit',
                'weight' => 15,
                'low_min' => 0,
                'low_max' => 150,
                'medium_min' => 151,
                'medium_max' => 400,
                'high_min' => 401,
                'high_max' => 999999999,
                'status' => 'aktif',
                'description' => 'Jumlah klik produk selama live.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'C5',
                'name' => 'Engagement',
                'source_column' => 'Likes + Comments + Shares',
                'type' => 'benefit',
                'weight' => 20,
                'low_min' => 0,
                'low_max' => 700,
                'medium_min' => 701,
                'medium_max' => 2000,
                'high_min' => 2001,
                'high_max' => 999999999,
                'status' => 'aktif',
                'description' => 'Gabungan interaksi penonton: likes, komentar, dan share.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
