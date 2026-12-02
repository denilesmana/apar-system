<?php

namespace App\Http\Controllers;

use App\Models\Extinguisher;
use App\Services\QrCode;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class QrCodeController extends Controller
{
    public function show(Extinguisher $extinguisher, QrCode $qr): Response
    {
        return response($qr->svg($extinguisher->scanUrl(), 600), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => "inline; filename=\"qr-{$extinguisher->code}.svg\"",
        ]);
    }

    public function print(Request $request, QrCode $qr): View
    {
        $ids = array_filter((array) $request->input('ids', []), 'is_numeric');

        $extinguishers = Extinguisher::active()
            ->with('location', 'type')
            ->when($ids, fn ($q) => $q->whereIn('id', $ids))
            ->orderBy('code')
            ->get()
            ->each(fn (Extinguisher $e) => $e->setAttribute('qr_svg', $qr->svg($e->scanUrl(), 200)));

        return view('qr.print', compact('extinguishers'));
    }
}
