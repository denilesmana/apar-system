<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extinguishers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('qr_token', 40)->unique();
            $table->foreignId('extinguisher_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->string('brand', 50)->nullable();
            $table->string('serial_number', 50)->nullable();
            $table->decimal('capacity_kg', 5, 2);
            $table->date('manufactured_at')->nullable();
            $table->date('expires_at');
            $table->date('last_refilled_at')->nullable();
            $table->string('last_condition', 20)->nullable();
            $table->timestamp('last_inspected_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['is_active', 'expires_at']);
            $table->index('last_inspected_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extinguishers');
    }
};
