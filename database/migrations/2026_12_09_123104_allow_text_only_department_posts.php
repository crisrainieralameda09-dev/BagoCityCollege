<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['department_posters', 'department_achievements'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('image_path')->nullable()->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['department_posters', 'department_achievements'] as $tableName) {
            DB::table($tableName)->whereNull('image_path')->update(['image_path' => '']);

            Schema::table($tableName, function (Blueprint $table): void {
                $table->string('image_path')->nullable(false)->change();
            });
        }
    }
};
