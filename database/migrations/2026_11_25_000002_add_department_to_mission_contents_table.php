<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mission_contents', function (Blueprint $table) {
            $table->string('department')->nullable()->after('title');
            $table->string('theme')->nullable()->after('department');
        });
    }

    public function down(): void
    {
        Schema::table('mission_contents', function (Blueprint $table) {
            $table->dropColumn(['department', 'theme']);
        });
    }
};
