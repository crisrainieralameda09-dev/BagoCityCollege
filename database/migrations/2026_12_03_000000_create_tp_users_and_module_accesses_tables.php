<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tp_users', function (Blueprint $table) {
            $table->id();
            $table->string('api_id')->unique();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('role')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('module_accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('tp_user_id')->nullable()->index();
            $table->string('module_key');
            $table->timestamps();
            $table->unique(['user_id', 'tp_user_id', 'module_key'], 'module_access_unique');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('tp_user_id')->nullable()->index()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('tp_user_id');
        });
        Schema::dropIfExists('module_accesses');
        Schema::dropIfExists('tp_users');
    }
};
