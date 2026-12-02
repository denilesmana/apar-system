<?php

namespace App\Http\Controllers;

use App\Models\Extinguisher;
use Illuminate\Http\RedirectResponse;

class ExtinguisherTokenController extends Controller
{
    public function update(Extinguisher $extinguisher): RedirectResponse
    {
        $extinguisher->forceFill(['qr_token' => Extinguisher::newToken()])->save();

        return back()->with('success', 'QR baru dibuat. Stiker lama tidak berlaku lagi, silakan cetak ulang.');
    }
}
