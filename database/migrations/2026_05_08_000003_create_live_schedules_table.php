<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jadwal', 30)->unique();
            $table->date('tanggal_live');
            $table->string('hari', 20);
            $table->foreignId('talent_id')->constrained('talents')->cascadeOnDelete();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->string('sesi', 50)->nullable();
            $table->string('tema_produk', 150)->nullable();
            $table->enum('status', ['terjadwal', 'selesai', 'batal'])->default('terjadwal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_schedules');
    }
};
