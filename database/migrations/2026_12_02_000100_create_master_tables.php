<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('building', 100);
            $table->string('floor', 20)->nullable();
            $table->string('area', 100);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('extinguisher_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('fire_classes', 20)->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('checklist_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_items');
        Schema::dropIfExists('extinguisher_types');
        Schema::dropIfExists('locations');
    }
};
