<?php

namespace App\Http\Controllers;

use App\Models\BikeReview;
use App\Services\RecommendationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function index(Request $request, RecommendationService $recommendations): View
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:280'],
            'category' => ['nullable', 'string', Rule::in(array_keys(BikeReview::CATEGORIES))],
            'max_price' => ['nullable', 'numeric', 'min:100', 'max:100000'],
            'focus' => ['nullable', 'string', Rule::in(['beginner', 'commute', 'sport', 'touring', 'mileage'])],
        ]);

        $prompt = trim((string) ($data['q'] ?? ''));
        $filters = [
            'category' => $data['category'] ?? null,
            'max_price' => isset($data['max_price']) ? (float) $data['max_price'] : null,
            'focus' => $data['focus'] ?? null,
        ];

        $hasFilters = ($filters['category'] ?? null)
            || ($filters['max_price'] ?? null)
            || ($filters['focus'] ?? null);

        $result = $recommendations->recommend(
            $request->user(),
            $prompt !== '' ? $prompt : null,
            (int) config('ai.limits.page', 9),
            $filters
        );

        $suggestions = [
            'Beginner city scooter under $2500',
            'Sport bike for weekend canyon rides',
            'Fuel-efficient daily commute under 200cc',
            'Comfortable cruiser for long highway trips',
            'Dirt bike for trail weekends',
        ];

        $budgetOptions = [
            '' => 'Any budget',
            '1500' => 'Under $1,500',
            '2500' => 'Under $2,500',
            '5000' => 'Under $5,000',
            '10000' => 'Under $10,000',
            '20000' => 'Under $20,000',
        ];

        $focusOptions = [
            '' => 'Any ride style',
            'beginner' => 'Beginner / first bike',
            'commute' => 'Daily commute',
            'sport' => 'Sport / weekend fun',
            'touring' => 'Touring comfort',
            'mileage' => 'Best fuel economy',
        ];

        return view('recommendations.index', [
            'recommendations' => $result['recommendations'],
            'intent' => $result['intent'],
            'personalized' => $result['personalized'],
            'prompt' => $prompt,
            'filters' => $filters,
            'hasFilters' => (bool) $hasFilters || $prompt !== '',
            'suggestions' => $suggestions,
            'categories' => BikeReview::CATEGORIES,
            'budgetOptions' => $budgetOptions,
            'focusOptions' => $focusOptions,
            'openaiReady' => filled(config('ai.openai.key')),
        ]);
    }
}
