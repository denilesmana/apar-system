<?php

namespace App\Services;

use App\Enums\Condition;
use App\Enums\MaintenanceType;
use App\Models\Extinguisher;
use App\Models\Maintenance;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class MaintenanceRecorder
{
    public function record(
        Extinguisher $extinguisher,
        User $user,
        MaintenanceType $type,
        CarbonInterface $performedAt,
        ?CarbonInterface $newExpiresAt = null,
        ?string $vendor = null,
        ?string $notes = null,
    ): Maintenance {
        return DB::transaction(function () use ($extinguisher, $user, $type, $performedAt, $newExpiresAt, $vendor, $notes) {
            $updatesExpiry = $type->updatesExpiry() && $newExpiresAt !== null;

            $maintenance = $extinguisher->maintenances()->create([
                'user_id' => $user->id,
                'type' => $type,
                'performed_at' => $performedAt,
                'previous_expires_at' => $extinguisher->expires_at,
                'new_expires_at' => $updatesExpiry ? $newExpiresAt : null,
                'vendor' => $vendor,
                'notes' => $notes,
            ]);

            if ($updatesExpiry) {
                $extinguisher->expires_at = $newExpiresAt;
            }

            if (in_array($type, [MaintenanceType::Refill, MaintenanceType::Replacement], true)) {
                $extinguisher->last_refilled_at = $performedAt;
                $extinguisher->last_condition = Condition::Baik;
            }

            $extinguisher->save();

            return $maintenance;
        });
    }
}
