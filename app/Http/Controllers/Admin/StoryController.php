<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoryController extends Controller
{
    public function index()
    {
        return view('admin.website.stories.index', ['stories' => Story::latest('id')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.website.stories.form', ['story' => new Story(['is_published' => true, 'published_at' => now()])]);
    }

    public function store(Request $request)
    {
        $data = $this->data($request);
        $data['slug'] = Story::uniqueSlug($data['title']);
        Story::create($data);

        return redirect()->route('admin.stories.index')->with('success', 'Story published.');
    }

    public function edit(Story $story)
    {
        return view('admin.website.stories.form', compact('story'));
    }

    public function update(Request $request, Story $story)
    {
        $story->update($this->data($request, $story));

        return redirect()->route('admin.stories.index')->with('success', 'Story updated.');
    }

    public function destroy(Story $story)
    {
        $story->image_path && Storage::disk('public')->delete($story->image_path);
        $story->delete();

        return back()->with('success', 'Story deleted.');
    }

    private function data(Request $request, ?Story $story = null): array
    {
        $v = $request->validate([
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string|max:100000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'published_at' => 'nullable|date',
        ]);
        $data = [
            'title' => $v['title'], 'excerpt' => $v['excerpt'] ?? null, 'body' => $v['body'],
            'is_published' => $request->boolean('is_published'),
            'published_at' => $v['published_at'] ?? now(),
        ];
        if ($request->hasFile('image')) {
            $story?->image_path && Storage::disk('public')->delete($story->image_path);
            $data['image_path'] = $request->file('image')->store('stories', 'public');
        }

        return $data;
    }
}
