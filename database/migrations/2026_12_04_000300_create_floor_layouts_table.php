<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('floor_layouts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('building', 100)->nullable();
            $table->string('floor', 20)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['building', 'floor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('floor_layouts');
    }
};
