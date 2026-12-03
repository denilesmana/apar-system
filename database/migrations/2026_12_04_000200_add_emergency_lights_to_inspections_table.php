<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Satu tabel inspeksi untuk APAR dan lampu darurat.
 * Setiap baris terikat ke tepat satu alat: extinguisher_id ATAU emergency_light_id.
 * Data inspeksi APAR yang sudah ada tidak berubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inspections', function (Blueprint $table) {
            $table->foreignId('extinguisher_id')->nullable()->change();
            $table->foreignId('emergency_light_id')->nullable()->after('extinguisher_id')
                ->constrained()->cascadeOnDelete();

            $table->index(['emergency_light_id', 'inspected_at']);
        });

        Schema::table('checklist_items', function (Blueprint $table) {
            $table->string('category', 20)->default('apar')->after('id');
            $table->index(['category', 'is_active']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE inspections ADD CONSTRAINT inspections_one_subject CHECK (num_nonnulls(extinguisher_id, emergency_light_id) = 1)');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE inspections DROP CONSTRAINT IF EXISTS inspections_one_subject');
        }

        Schema::table('checklist_items', function (Blueprint $table) {
            $table->dropIndex(['category', 'is_active']);
            $table->dropColumn('category');
        });

        DB::table('inspections')->whereNull('extinguisher_id')->delete();

        Schema::table('inspections', function (Blueprint $table) {
            $table->dropIndex(['emergency_light_id', 'inspected_at']);
            $table->dropConstrainedForeignId('emergency_light_id');
            $table->foreignId('extinguisher_id')->nullable(false)->change();
        });
    }
};
