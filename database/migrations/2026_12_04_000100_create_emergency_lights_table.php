<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_lights', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('type', 20);
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->string('brand', 50)->nullable();
            $table->string('serial_number', 50)->nullable();
            $table->date('installed_at')->nullable();
            $table->string('last_condition', 20)->nullable();
            $table->timestamp('last_inspected_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'type']);
            $table->index('last_inspected_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_lights');
    }
};
