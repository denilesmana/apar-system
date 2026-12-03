<?php

namespace App\Http\Controllers;

use App\Http\Requests\FloorLayoutRequest;
use App\Models\FloorLayout;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FloorLayoutController extends Controller
{
    public function index(Request $request): View
    {
        $building = $request->query('building');

        return view('floor-layouts.index', [
            'layouts' => FloorLayout::query()
                ->with('uploader')
                ->when($building, fn ($q, $b) => $q->where('building', $b))
                ->orderBy('building')
                ->orderBy('floor')
                ->orderBy('title')
                ->paginate(12)
                ->withQueryString(),
            'buildings' => FloorLayout::whereNotNull('building')->distinct()->orderBy('building')->pluck('building'),
            'building' => $building,
        ]);
    }

    public function show(FloorLayout $layout): View
    {
        return view('floor-layouts.show', ['layout' => $layout->load('uploader')]);
    }

    public function create(): View
    {
        return view('floor-layouts.form', $this->formData(new FloorLayout));
    }

    public function store(FloorLayoutRequest $request): RedirectResponse
    {
        $layout = FloorLayout::create([
            ...$request->safe()->except('image'),
            'image_path' => $request->file('image')->store(FloorLayout::DIRECTORY, FloorLayout::DISK),
            'uploaded_by' => $request->user()->id,
        ]);

        return redirect()->route('layouts.show', $layout)->with('success', "Denah \"{$layout->title}\" berhasil diunggah.");
    }

    public function edit(FloorLayout $layout): View
    {
        return view('floor-layouts.form', $this->formData($layout));
    }

    public function update(FloorLayoutRequest $request, FloorLayout $layout): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $oldPath = null;

        if ($request->hasFile('image')) {
            $oldPath = $layout->image_path;
            $data['image_path'] = $request->file('image')->store(FloorLayout::DIRECTORY, FloorLayout::DISK);
            $data['uploaded_by'] = $request->user()->id;
        }

        $layout->update($data);

        if ($oldPath) {
            Storage::disk(FloorLayout::DISK)->delete($oldPath);
        }

        return redirect()->route('layouts.show', $layout)->with('success', 'Denah berhasil diperbarui.');
    }

    public function destroy(FloorLayout $layout): RedirectResponse
    {
        $layout->delete();

        return redirect()->route('layouts.index')->with('success', "Denah \"{$layout->title}\" dihapus.");
    }

    private function formData(FloorLayout $layout): array
    {
        return [
            'layout' => $layout,
            'buildings' => Location::distinct()->orderBy('building')->pluck('building'),
        ];
    }
}
