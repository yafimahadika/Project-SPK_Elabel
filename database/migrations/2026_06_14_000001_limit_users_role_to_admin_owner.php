<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'supervisor')->update(['role' => 'owner']);
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'owner') NOT NULL DEFAULT 'admin'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'supervisor', 'owner') NOT NULL DEFAULT 'admin'");
    }
};
