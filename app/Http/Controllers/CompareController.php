<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $rawIds = collect(explode(',', (string) $request->query('bikes', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter(fn ($id) => $id > 0)
            ->values();

        $duplicateAttempt = $rawIds->count() !== $rawIds->unique()->count();

        $ids = $rawIds->unique()->take(3)->values();

        if ($duplicateAttempt) {
            return redirect()
                ->route('compare.index', $ids->isNotEmpty() ? ['bikes' => $ids->implode(',')] : [])
                ->withErrors(['compare' => 'You already added that bike. Pick a different one to compare.']);
        }

        $selected = $ids->isEmpty()
            ? collect()
            : BikeReview::published()->with('user')->whereIn('id', $ids)->get()
                ->sortBy(fn ($bike) => $ids->search($bike->id))
                ->values();

        $catalog = BikeReview::published()
            ->orderBy('bike_name')
            ->get(['id', 'bike_name', 'brand', 'category', 'rating']);

        return view('compare.index', [
            'selected' => $selected,
            'catalog' => $catalog,
            'ids' => $ids,
            'rows' => [
                'Brand' => fn ($b) => $b->brand ?: '—',
                'Category' => fn ($b) => $b->categoryLabel(),
                'Year' => fn ($b) => $b->year ?: '—',
                'Engine' => fn ($b) => $b->engine_cc ? $b->engine_cc.' cc' : '—',
                'Horsepower' => fn ($b) => $b->horsepower ? $b->horsepower.' HP' : '—',
                'Torque' => fn ($b) => $b->torque_nm ? $b->torque_nm.' Nm' : '—',
                'Weight' => fn ($b) => $b->weight_kg ? $b->weight_kg.' kg' : '—',
                'Top speed' => fn ($b) => $b->top_speed_kmh ? $b->top_speed_kmh.' km/h' : '—',
                'Mileage' => fn ($b) => $b->mileage_kmpl ? $b->mileage_kmpl.' km/l' : '—',
                'Price' => fn ($b) => $b->formattedPrice(),
                'Overall rating' => fn ($b) => number_format((float) $b->rating, 1).'/5',
            ],
        ]);
    }

    public function add(Request $request, BikeReview $review): RedirectResponse
    {
        if ($review->status !== 'published') {
            return back()->withErrors(['compare' => 'Only published bikes can be compared.']);
        }

        $ids = collect(explode(',', (string) $request->session()->get('compare_ids', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        // Also merge any bikes already in the query string so card clicks stay in sync.
        $queryIds = collect(explode(',', (string) $request->query('bikes', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter(fn ($id) => $id > 0);
        $ids = $ids->merge($queryIds)->unique()->values();

        if ($ids->contains($review->id)) {
            return redirect()
                ->route('compare.index', ['bikes' => $ids->implode(',')])
                ->withErrors(['compare' => 'You already added that bike. Pick a different one to compare.']);
        }

        if ($ids->count() >= 3) {
            return redirect()
                ->route('compare.index', ['bikes' => $ids->implode(',')])
                ->withErrors(['compare' => 'You can compare up to 3 bikes. Remove one first.']);
        }

        $ids->push($review->id);
        $request->session()->put('compare_ids', $ids->implode(','));

        return redirect()
            ->route('compare.index', ['bikes' => $ids->implode(',')])
            ->with('success', $review->bike_name.' added to compare.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('compare_ids');

        return redirect()->route('compare.index')->with('success', 'Comparison cleared.');
    }
}
