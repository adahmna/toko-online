<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('customers', 'google_token')) {
            DB::statement('ALTER TABLE `customers` MODIFY `google_token` TEXT NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('customers', 'google_token')) {
            DB::statement('ALTER TABLE `customers` MODIFY `google_token` VARCHAR(255) NULL');
        }
    }
};