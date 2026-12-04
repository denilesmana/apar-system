<?php

namespace App\Http\Controllers;

use App\Models\Extinguisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function show(string $token): View
    {
        $extinguisher = Extinguisher::where('qr_token', $token)
            ->with(['type', 'location', 'latestInspection.inspector'])
            ->firstOrFail();

        if (auth()->guest() && $extinguisher->is_active) {
            // Setelah login petugas langsung ke form inspeksi APAR ini;
            // viewer (tanpa hak inspeksi) diarahkan ke detail APAR oleh LoginController.
            redirect()->setIntendedUrl(route('inspections.create', $extinguisher));
            session()->put('scan.extinguisher', $extinguisher->id);
        }

        return view('scan.show', compact('extinguisher'));
    }

    public function index(): View
    {
        return view('scan.index');
    }

    public function lookup(Request $request): RedirectResponse
    {
        $value = trim($request->validate(['code' => ['required', 'string', 'max:255']])['code']);
        $token = Str::contains($value, '/a/') ? Str::afterLast($value, '/a/') : $value;

        $extinguisher = Extinguisher::where('qr_token', $token)
            ->orWhereRaw('upper(code) = ?', [Str::upper($value)])
            ->first();

        if (! $extinguisher) {
            return back()->withInput()->withErrors(['code' => 'APAR dengan kode tersebut tidak ditemukan.']);
        }

        return redirect()->route('scan.show', $extinguisher->qr_token);
    }
}
