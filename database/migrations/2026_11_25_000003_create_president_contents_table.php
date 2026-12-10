<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('president_contents', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Office of the College President');
            $table->string('name')->nullable();
            $table->string('position')->nullable();
            $table->longText('content');
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('president_contents');
    }
};
