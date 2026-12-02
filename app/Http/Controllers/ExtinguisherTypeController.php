<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtinguisherTypeRequest;
use App\Models\ExtinguisherType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExtinguisherTypeController extends Controller
{
    public function index(): View
    {
        return view('types.index', [
            'types' => ExtinguisherType::withCount('extinguishers')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('types.form', ['type' => new ExtinguisherType]);
    }

    public function store(ExtinguisherTypeRequest $request): RedirectResponse
    {
        ExtinguisherType::create($request->validated());

        return redirect()->route('types.index')->with('success', 'Jenis APAR berhasil ditambahkan.');
    }

    public function edit(ExtinguisherType $type): View
    {
        return view('types.form', compact('type'));
    }

    public function update(ExtinguisherTypeRequest $request, ExtinguisherType $type): RedirectResponse
    {
        $type->update($request->validated());

        return redirect()->route('types.index')->with('success', 'Jenis APAR berhasil diperbarui.');
    }

    public function destroy(ExtinguisherType $type): RedirectResponse
    {
        if ($type->extinguishers()->exists()) {
            return back()->with('error', 'Jenis ini masih dipakai oleh APAR, tidak bisa dihapus.');
        }

        $type->delete();

        return redirect()->route('types.index')->with('success', 'Jenis APAR dihapus.');
    }
}
