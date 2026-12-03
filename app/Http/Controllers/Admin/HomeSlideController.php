<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeSlideController extends Controller
{
    public function index()
    {
        return view('admin.website.slides.index', ['slides' => HomeSlide::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.website.slides.form', ['slide' => new HomeSlide(['is_active' => true, 'sort_order' => (int) HomeSlide::max('sort_order') + 1])]);
    }

    public function store(Request $request)
    {
        HomeSlide::create($this->data($request));

        return redirect()->route('admin.slides.index')->with('success', 'Slide added.');
    }

    public function edit(HomeSlide $slide)
    {
        return view('admin.website.slides.form', compact('slide'));
    }

    public function update(Request $request, HomeSlide $slide)
    {
        $slide->update($this->data($request, $slide));

        return redirect()->route('admin.slides.index')->with('success', 'Slide updated.');
    }

    public function destroy(HomeSlide $slide)
    {
        $slide->image_path && Storage::disk('public')->delete($slide->image_path);
        $slide->delete();

        return back()->with('success', 'Slide deleted.');
    }

    private function data(Request $request, ?HomeSlide $slide = null): array
    {
        $v = $request->validate([
            'title' => 'required|string|max:120',
            'subtitle' => 'nullable|string|max:300',
            'link_label' => 'nullable|string|max:40|required_with:link_url',
            'link_url' => ['nullable', 'string', 'max:500', 'regex:#^(/|https?://)#i'],
            'sort_order' => 'nullable|integer|min:0|max:999',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:6144',
        ]);
        $data = [
            'title' => $v['title'], 'subtitle' => $v['subtitle'] ?? null,
            'link_label' => $v['link_label'] ?? null, 'link_url' => $v['link_url'] ?? null,
            'sort_order' => $v['sort_order'] ?? 0, 'is_active' => $request->boolean('is_active'),
        ];
        if ($request->hasFile('image')) {
            $slide?->image_path && Storage::disk('public')->delete($slide->image_path);
            $data['image_path'] = $request->file('image')->store('home-slides', 'public');
        }

        return $data;
    }
}
