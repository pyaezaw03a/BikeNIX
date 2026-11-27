<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BikeReviewController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $q = $request->string('q')->toString();

        $reviews = BikeReview::published()
            ->with('user')
            ->when($category && array_key_exists($category, BikeReview::CATEGORIES), fn ($query) => $query->where('category', $category))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('bike_name', 'like', "%{$q}%")
                        ->orWhere('brand', 'like', "%{$q}%")
                        ->orWhere('title', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('reviews.index', [
            'reviews' => $reviews,
            'categories' => BikeReview::CATEGORIES,
            'activeCategory' => $category ?: 'all',
            'q' => $q,
        ]);
    }

    public function show(string $slug): View
    {
        $review = BikeReview::published()->where('slug', $slug)->with('user')->firstOrFail();

        $related = BikeReview::published()
            ->where('category', $review->category)
            ->where('id', '!=', $review->id)
            ->latest()
            ->take(3)
            ->get();

        return view('reviews.show', compact('review', 'related'));
    }

    public function create(): View
    {
        return view('reviews.create', [
            'categories' => BikeReview::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bike_name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'in:'.implode(',', array_keys(BikeReview::CATEGORIES))],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:20'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = null;
        $photoName = null;
        if ($request->hasFile('photo')) {
            $photoName = $request->file('photo')->getClientOriginalName();
            $photoPath = $request->file('photo')->store('bikes', 'public');
        }

        $rating = round((float) $data['rating'], 1);

        BikeReview::create([
            'user_id' => $request->user()->id,
            'status' => 'under_review',
            'bike_name' => $data['bike_name'],
            'category' => $data['category'],
            'rating' => $rating,
            'category_ratings' => [
                'power' => $rating,
                'handling' => $rating,
                'comfort' => $rating,
                'design' => $rating,
                'value' => $rating,
            ],
            'title' => $data['title'],
            'body' => $data['body'],
            'pros' => [],
            'cons' => [],
            'photo_path' => $photoPath,
            'photo_name' => $photoName,
        ]);

        return redirect()
            ->route('account')
            ->with('success', 'Submitted! Your bike is pending admin review.');
    }

    public function account(Request $request): View
    {
        $reviews = BikeReview::where('user_id', $request->user()->id)->latest()->get();

        return view('account', compact('reviews'));
    }
}
