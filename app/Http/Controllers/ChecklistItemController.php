<?php

namespace App\Http\Controllers;

use App\Enums\ChecklistCategory;
use App\Http\Requests\ChecklistItemRequest;
use App\Models\ChecklistItem;
use App\Models\InspectionResult;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChecklistItemController extends Controller
{
    public function index(Request $request): View
    {
        $category = $this->category($request);

        return view('checklist.index', [
            'category' => $category,
            'categories' => ChecklistCategory::cases(),
            'items' => ChecklistItem::forCategory($category)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $category = $this->category($request);

        return view('checklist.form', [
            'item' => new ChecklistItem([
                'category' => $category,
                'sort_order' => (ChecklistItem::forCategory($category)->max('sort_order') ?? 0) + 1,
                'is_active' => true,
            ]),
            'categories' => ChecklistCategory::cases(),
        ]);
    }

    public function store(ChecklistItemRequest $request): RedirectResponse
    {
        $item = ChecklistItem::create($request->validated());

        return redirect()->route('checklist.index', ['category' => $item->category->value])->with('success', 'Poin checklist berhasil ditambahkan.');
    }

    public function edit(ChecklistItem $item): View
    {
        return view('checklist.form', [
            'item' => $item,
            'categories' => ChecklistCategory::cases(),
        ]);
    }

    public function update(ChecklistItemRequest $request, ChecklistItem $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()->route('checklist.index', ['category' => $item->category->value])->with('success', 'Poin checklist berhasil diperbarui.');
    }

    public function destroy(ChecklistItem $item): RedirectResponse
    {
        if (InspectionResult::where('checklist_item_id', $item->id)->exists()) {
            $item->update(['is_active' => false]);

            return back()->with('success', 'Poin ini sudah punya riwayat, jadi dinonaktifkan (tidak dihapus).');
        }

        $item->delete();

        return redirect()->route('checklist.index', ['category' => $item->category->value])->with('success', 'Poin checklist dihapus.');
    }

    private function category(Request $request): ChecklistCategory
    {
        return ChecklistCategory::tryFrom((string) $request->query('category')) ?? ChecklistCategory::Apar;
    }
}
