<?php

namespace App\Services;

use App\Enums\Condition;
use App\Models\EmergencyLight;
use App\Models\Extinguisher;
use App\Models\Inspection;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class InspectionRecorder
{
    /**
     * Simpan hasil pengecekan APAR atau lampu darurat, lalu perbarui status terakhir alatnya.
     *
     * @param  array<int, array{result: string, notes?: ?string}>  $results  keyed by checklist_item_id
     * @param  array<int, UploadedFile>  $photos
     */
    public function record(
        Extinguisher|EmergencyLight $subject,
        User $inspector,
        Condition $condition,
        array $results,
        ?string $notes = null,
        array $photos = [],
        ?float $latitude = null,
        ?float $longitude = null,
    ): Inspection {
        return DB::transaction(function () use ($subject, $inspector, $condition, $results, $notes, $photos, $latitude, $longitude) {
            $inspection = $subject->inspections()->create([
                'user_id' => $inspector->id,
                'inspected_at' => now(),
                'condition' => $condition,
                'notes' => $notes,
                'latitude' => $latitude,
                'longitude' => $longitude,
            ]);

            $inspection->results()->createMany(
                collect($results)->map(fn (array $row, int $itemId) => [
                    'checklist_item_id' => $itemId,
                    'result' => $row['result'],
                    'notes' => $row['notes'] ?? null,
                ])->values()->all()
            );

            foreach ($photos as $photo) {
                $inspection->photos()->create([
                    'path' => $photo->store("inspections/{$inspection->inspected_at->format('Y/m')}", 'public'),
                ]);
            }

            $subject->forceFill([
                'last_condition' => $condition,
                'last_inspected_at' => $inspection->inspected_at,
            ])->save();

            return $inspection;
        });
    }
}
