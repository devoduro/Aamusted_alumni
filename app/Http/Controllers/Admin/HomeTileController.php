<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeTile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeTileController extends Controller
{
    public function index()
    {
        return view('admin.website.tiles.index', ['tiles' => HomeTile::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.website.tiles.form', ['tile' => new HomeTile(['is_active' => true, 'sort_order' => (int) HomeTile::max('sort_order') + 1])]);
    }

    public function store(Request $request)
    {
        HomeTile::create($this->data($request));

        return redirect()->route('admin.tiles.index')->with('success', 'Tile added.');
    }

    public function edit(HomeTile $tile)
    {
        return view('admin.website.tiles.form', compact('tile'));
    }

    public function update(Request $request, HomeTile $tile)
    {
        $tile->update($this->data($request, $tile));

        return redirect()->route('admin.tiles.index')->with('success', 'Tile updated.');
    }

    public function destroy(HomeTile $tile)
    {
        $tile->image_path && Storage::disk('public')->delete($tile->image_path);
        $tile->delete();

        return back()->with('success', 'Tile deleted.');
    }

    private function data(Request $request, ?HomeTile $tile = null): array
    {
        $v = $request->validate([
            'title' => 'required|string|max:80',
            // Internal paths (/jobs) or full http(s) links only; no javascript: URLs.
            'url' => ['required', 'string', 'max:500', 'regex:#^(/|https?://)#i'],
            'sort_order' => 'nullable|integer|min:0|max:999',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
        $data = ['title' => $v['title'], 'url' => $v['url'], 'sort_order' => $v['sort_order'] ?? 0, 'is_active' => $request->boolean('is_active')];
        if ($request->hasFile('image')) {
            $tile?->image_path && Storage::disk('public')->delete($tile->image_path);
            $data['image_path'] = $request->file('image')->store('home-tiles', 'public');
        }

        return $data;
    }
}
