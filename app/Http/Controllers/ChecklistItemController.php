<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChecklistItemRequest;
use App\Models\ChecklistItem;
use App\Models\InspectionResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChecklistItemController extends Controller
{
    public function index(): View
    {
        return view('checklist.index', [
            'items' => ChecklistItem::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('checklist.form', ['item' => new ChecklistItem([
            'sort_order' => (ChecklistItem::max('sort_order') ?? 0) + 1,
            'is_active' => true,
        ])]);
    }

    public function store(ChecklistItemRequest $request): RedirectResponse
    {
        ChecklistItem::create($request->validated());

        return redirect()->route('checklist.index')->with('success', 'Poin checklist berhasil ditambahkan.');
    }

    public function edit(ChecklistItem $item): View
    {
        return view('checklist.form', compact('item'));
    }

    public function update(ChecklistItemRequest $request, ChecklistItem $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()->route('checklist.index')->with('success', 'Poin checklist berhasil diperbarui.');
    }

    public function destroy(ChecklistItem $item): RedirectResponse
    {
        if (InspectionResult::where('checklist_item_id', $item->id)->exists()) {
            $item->update(['is_active' => false]);

            return back()->with('success', 'Poin ini sudah punya riwayat, jadi dinonaktifkan (tidak dihapus).');
        }

        $item->delete();

        return redirect()->route('checklist.index')->with('success', 'Poin checklist dihapus.');
    }
}
