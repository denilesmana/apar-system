<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('extinguisher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamp('inspected_at');
            $table->string('condition', 20);
            $table->text('notes')->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->timestamps();

            $table->index(['extinguisher_id', 'inspected_at']);
            $table->index('inspected_at');
        });

        Schema::create('inspection_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained()->cascadeOnDelete();
            $table->foreignId('checklist_item_id')->constrained()->restrictOnDelete();
            $table->string('result', 10);
            $table->string('notes')->nullable();

            $table->unique(['inspection_id', 'checklist_item_id']);
        });

        Schema::create('inspection_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('extinguisher_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('type', 20);
            $table->date('performed_at');
            $table->date('previous_expires_at')->nullable();
            $table->date('new_expires_at')->nullable();
            $table->string('vendor', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['extinguisher_id', 'performed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
        Schema::dropIfExists('inspection_photos');
        Schema::dropIfExists('inspection_results');
        Schema::dropIfExists('inspections');
    }
};
