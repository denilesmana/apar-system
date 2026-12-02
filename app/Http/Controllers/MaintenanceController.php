<?php

namespace App\Http\Controllers;

use App\Enums\MaintenanceType;
use App\Http\Requests\MaintenanceRequest;
use App\Models\Extinguisher;
use App\Services\MaintenanceRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function create(Extinguisher $extinguisher): View
    {
        return view('maintenances.create', [
            'extinguisher' => $extinguisher->load('type', 'location'),
            'types' => MaintenanceType::cases(),
        ]);
    }

    public function store(MaintenanceRequest $request, Extinguisher $extinguisher, MaintenanceRecorder $recorder): RedirectResponse
    {
        $data = $request->validated();

        $recorder->record(
            extinguisher: $extinguisher,
            user: $request->user(),
            type: MaintenanceType::from($data['type']),
            performedAt: Carbon::parse($data['performed_at']),
            newExpiresAt: isset($data['new_expires_at']) ? Carbon::parse($data['new_expires_at']) : null,
            vendor: $data['vendor'] ?? null,
            notes: $data['notes'] ?? null,
        );

        return redirect()
            ->route('extinguishers.show', $extinguisher)
            ->with('success', 'Data perawatan tersimpan dan tanggal kadaluarsa sudah diperbarui.');
    }
}
