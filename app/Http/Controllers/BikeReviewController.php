<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use App\Services\RecommendationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BikeReviewController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $q = $request->string('q')->toString();
        $brand = $request->string('brand')->toString();
        $sort = $request->string('sort')->toString() ?: 'newest';
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $minCc = $request->input('min_cc');
        $maxCc = $request->input('max_cc');
        $minRating = $request->input('min_rating');

        $reviews = BikeReview::published()
            ->with('user')
            ->when($category && array_key_exists($category, BikeReview::CATEGORIES), fn ($query) => $query->where('category', $category))
            ->when($brand !== '', fn ($query) => $query->where('brand', $brand))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('bike_name', 'like', "%{$q}%")
                        ->orWhere('brand', 'like', "%{$q}%")
                        ->orWhere('title', 'like', "%{$q}%")
                        ->orWhere('body', 'like', "%{$q}%");
                });
            })
            ->when(is_numeric($minPrice), fn ($query) => $query->where('price', '>=', (float) $minPrice))
            ->when(is_numeric($maxPrice), fn ($query) => $query->where('price', '<=', (float) $maxPrice))
            ->when(is_numeric($minCc), fn ($query) => $query->where('engine_cc', '>=', (int) $minCc))
            ->when(is_numeric($maxCc), fn ($query) => $query->where('engine_cc', '<=', (int) $maxCc))
            ->when(is_numeric($minRating), fn ($query) => $query->where('rating', '>=', (float) $minRating))
            ->when($sort === 'rating', fn ($query) => $query->orderByDesc('rating')->orderByDesc('created_at'))
            ->when($sort === 'price_low', fn ($query) => $query->orderBy('price')->orderByDesc('created_at'))
            ->when($sort === 'price_high', fn ($query) => $query->orderByDesc('price')->orderByDesc('created_at'))
            ->when($sort === 'newest' || ! in_array($sort, ['rating', 'price_low', 'price_high'], true), fn ($query) => $query->latest())
            ->paginate(9)
            ->withQueryString();

        $brands = BikeReview::published()
            ->whereNotNull('brand')
            ->where('brand', '!=', '')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        return view('reviews.index', [
            'reviews' => $reviews,
            'categories' => BikeReview::CATEGORIES,
            'activeCategory' => $category ?: 'all',
            'q' => $q,
            'brand' => $brand,
            'sort' => $sort,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'minCc' => $minCc,
            'maxCc' => $maxCc,
            'minRating' => $minRating,
            'brands' => $brands,
        ]);
    }

    public function show(string $slug, RecommendationService $recommendations): View
    {
        $review = BikeReview::published()->where('slug', $slug)->with('user')->firstOrFail();

        $related = $recommendations->similarTo(
            $review,
            (int) config('ai.limits.similar', 3)
        );

        $isFavorited = auth()->check() && auth()->user()->hasFavorited($review);

        return view('reviews.show', compact('review', 'related', 'isFavorited'));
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
            'brand' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'in:'.implode(',', array_keys(BikeReview::CATEGORIES))],
            'year' => ['nullable', 'integer', 'min:1970', 'max:'.(date('Y') + 1)],
            'engine_cc' => ['nullable', 'integer', 'min:50', 'max:3000'],
            'horsepower' => ['nullable', 'numeric', 'min:1', 'max:500'],
            'weight_kg' => ['nullable', 'integer', 'min:40', 'max:500'],
            'top_speed_kmh' => ['nullable', 'integer', 'min:40', 'max:400'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'ownership' => ['nullable', 'string', 'max:64'],
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'min:20'],
            'pros' => ['nullable', 'string'],
            'cons' => ['nullable', 'string'],
            'rating_power' => ['required', 'numeric', 'min:1', 'max:5'],
            'rating_handling' => ['required', 'numeric', 'min:1', 'max:5'],
            'rating_comfort' => ['required', 'numeric', 'min:1', 'max:5'],
            'rating_design' => ['required', 'numeric', 'min:1', 'max:5'],
            'rating_value' => ['required', 'numeric', 'min:1', 'max:5'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = null;
        $photoName = null;
        if ($request->hasFile('photo')) {
            $photoName = $request->file('photo')->getClientOriginalName();
            $photoPath = $request->file('photo')->store('bikes', 'public');
        }

        $categoryRatings = [
            'power' => (float) $data['rating_power'],
            'handling' => (float) $data['rating_handling'],
            'comfort' => (float) $data['rating_comfort'],
            'design' => (float) $data['rating_design'],
            'value' => (float) $data['rating_value'],
        ];
        $rating = round(array_sum($categoryRatings) / count($categoryRatings), 1);

        $lines = fn (?string $text) => collect(preg_split('/\r\n|\r|\n/', (string) $text) ?: [])
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        BikeReview::create([
            'user_id' => $request->user()->id,
            'status' => 'under_review',
            'bike_name' => $data['bike_name'],
            'brand' => $data['brand'] ?? null,
            'category' => $data['category'],
            'year' => $data['year'] ?? null,
            'engine_cc' => $data['engine_cc'] ?? null,
            'horsepower' => $data['horsepower'] ?? null,
            'weight_kg' => $data['weight_kg'] ?? null,
            'top_speed_kmh' => $data['top_speed_kmh'] ?? null,
            'price' => $data['price'] ?? null,
            'ownership' => $data['ownership'] ?? null,
            'rating' => $rating,
            'category_ratings' => $categoryRatings,
            'title' => $data['title'],
            'body' => $data['body'],
            'pros' => $lines($data['pros'] ?? ''),
            'cons' => $lines($data['cons'] ?? ''),
            'photo_path' => $photoPath,
            'photo_name' => $photoName,
        ]);

        return redirect()
            ->route('account')
            ->with('success', 'Submitted! Your bike is pending admin review.');
    }

    public function account(Request $request, RecommendationService $recommendations): View
    {
        $reviews = BikeReview::where('user_id', $request->user()->id)->latest()->get();
        $favorites = $request->user()->favoriteBikes()->published()->latest('favorites.created_at')->take(6)->get();
        $stories = $request->user()->bikeStories()->latest()->get();
        $recommended = $recommendations->forUser(
            $request->user(),
            (int) config('ai.limits.account', 3)
        );

        return view('account', compact('reviews', 'favorites', 'stories', 'recommended'));
    }
}
