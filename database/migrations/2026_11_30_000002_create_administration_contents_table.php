<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administration_contents', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Office of Administration');
            $table->string('subtitle')->nullable();
            $table->longText('content')->nullable();
            $table->string('location')->nullable();
            $table->string('hours')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('head_name')->nullable();
            $table->string('head_position')->nullable();
            $table->text('head_message')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administration_contents');
    }
};
