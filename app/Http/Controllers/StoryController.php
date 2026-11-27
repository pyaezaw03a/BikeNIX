<?php

namespace App\Http\Controllers;

use App\Models\BikeStory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoryController extends Controller
{
    public function index(): View
    {
        $stories = BikeStory::live()
            ->with('user')
            ->latest()
            ->paginate(12);

        return view('stories.index', compact('stories'));
    }

    public function show(string $slug): View
    {
        $story = BikeStory::live()->where('slug', $slug)->with('user')->firstOrFail();

        $more = BikeStory::live()
            ->where('id', '!=', $story->id)
            ->latest()
            ->take(3)
            ->get();

        return view('stories.show', compact('story', 'more'));
    }

    public function create(): View
    {
        return view('stories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'bike_name' => ['nullable', 'string', 'max:160'],
            'body' => ['required', 'string', 'min:40'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = null;
        $photoName = null;
        if ($request->hasFile('photo')) {
            $photoName = $request->file('photo')->getClientOriginalName();
            $photoPath = $request->file('photo')->store('stories', 'public');
        }

        $story = BikeStory::create([
            'user_id' => $request->user()->id,
            'status' => 'live', // no admin approval needed
            'title' => $data['title'],
            'bike_name' => $data['bike_name'] ?? null,
            'body' => $data['body'],
            'photo_path' => $photoPath,
            'photo_name' => $photoName,
        ]);

        return redirect()
            ->route('stories.show', $story->slug)
            ->with('success', 'Your bike story is live.');
    }
}
