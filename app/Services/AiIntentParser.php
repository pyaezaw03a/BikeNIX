<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiIntentParser
{
    /**
     * Parse a free-text rider prompt into structured preference weights.
     *
     * @return array{
     *     category:?string,
     *     brand:?string,
     *     max_price:?float,
     *     min_price:?float,
     *     max_cc:?int,
     *     min_cc:?int,
     *     priorities:array<string,float>,
     *     keywords:array<int,string>,
     *     summary:string,
     *     source:string
     * }
     */
    public function parse(string $prompt): array
    {
        $prompt = trim($prompt);
        $fallback = $this->ruleBased($prompt);

        if ($prompt === '' || ! config('ai.openai.key')) {
            return $fallback;
        }

        try {
            $response = Http::baseUrl(rtrim((string) config('ai.openai.base_url'), '/'))
                ->withToken((string) config('ai.openai.key'))
                ->timeout((int) config('ai.openai.timeout', 20))
                ->acceptJson()
                ->post('/chat/completions', [
                    'model' => config('ai.openai.model', 'gpt-4o-mini'),
                    'temperature' => 0.2,
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You extract motorcycle recommendation intent for BikeNix. '
                                .'Return JSON with keys: category (scooter|sport|cruiser|dirt|bicycle or null), '
                                .'brand (string or null), min_price, max_price, min_cc, max_cc (numbers or null), '
                                .'priorities object with power,handling,comfort,design,value,mileage,budget each 0-1, '
                                .'keywords (array of short strings), summary (one short sentence).',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                ]);

            if (! $response->successful()) {
                return $fallback;
            }

            $content = data_get($response->json(), 'choices.0.message.content');
            $decoded = is_string($content) ? json_decode($content, true) : null;

            if (! is_array($decoded)) {
                return $fallback;
            }

            return $this->normalize($decoded, $prompt, 'openai');
        } catch (Throwable $e) {
            Log::warning('AI intent parse failed: '.$e->getMessage());

            return $fallback;
        }
    }

    /**
     * @return array{
     *     category:?string,
     *     brand:?string,
     *     max_price:?float,
     *     min_price:?float,
     *     max_cc:?int,
     *     min_cc:?int,
     *     priorities:array<string,float>,
     *     keywords:array<int,string>,
     *     summary:string,
     *     source:string
     * }
     */
    protected function ruleBased(string $prompt): array
    {
        $text = mb_strtolower($prompt);
        $priorities = [
            'power' => 0.35,
            'handling' => 0.35,
            'comfort' => 0.35,
            'design' => 0.25,
            'value' => 0.4,
            'mileage' => 0.3,
            'budget' => 0.35,
        ];

        $category = null;
        $map = [
            'scooter' => ['scooter', 'vespa', 'commuter scooter', 'underbone'],
            'sport' => ['sport', 'superbike', 'track', 'racing', 'cbr', 'ninja', 'r1', 'gsxr'],
            'cruiser' => ['cruiser', 'harley', 'touring', 'chopper', 'boulevard'],
            'dirt' => ['dirt', 'off-road', 'offroad', 'trail', 'motocross', 'enduro', 'mx'],
            'bicycle' => ['bicycle', 'bike lane', 'pedal', 'mtb', 'e-bike', 'ebike', 'cycle'],
        ];
        foreach ($map as $key => $needles) {
            foreach ($needles as $needle) {
                if (str_contains($text, $needle)) {
                    $category = $key;
                    break 2;
                }
            }
        }

        if (preg_match('/\b(beginner|first bike|new rider|learner)\b/', $text)) {
            $priorities['comfort'] = 0.9;
            $priorities['handling'] = 0.75;
            $priorities['power'] = 0.2;
            $priorities['value'] = 0.85;
        }
        if (preg_match('/\b(commute|daily|city|urban|traffic)\b/', $text)) {
            $priorities['mileage'] = 0.95;
            $priorities['comfort'] = 0.8;
            $priorities['handling'] = 0.7;
            $category ??= 'scooter';
        }
        if (preg_match('/\b(fast|power|speed|aggressive|adrenaline)\b/', $text)) {
            $priorities['power'] = 0.95;
            $priorities['handling'] = 0.8;
            $category ??= 'sport';
        }
        if (preg_match('/\b(comfort|tour|long ride|highway)\b/', $text)) {
            $priorities['comfort'] = 0.95;
            $priorities['value'] = 0.6;
            $category ??= 'cruiser';
        }
        if (preg_match('/\b(cheap|budget|affordable|value|inexpensive)\b/', $text)) {
            $priorities['budget'] = 1.0;
            $priorities['value'] = 0.95;
        }
        if (preg_match('/\b(fuel|mileage|efficient|economy|kmpl)\b/', $text)) {
            $priorities['mileage'] = 1.0;
        }

        $maxPrice = null;
        $minPrice = null;
        if (preg_match('/under\s*\$?\s*([\d,]+)/', $text, $m) || preg_match('/below\s*\$?\s*([\d,]+)/', $text, $m)) {
            $maxPrice = (float) str_replace(',', '', $m[1]);
            $priorities['budget'] = 0.9;
        }
        if (preg_match('/\$\s*([\d,]+)\s*-\s*\$?\s*([\d,]+)/', $text, $m)) {
            $minPrice = (float) str_replace(',', '', $m[1]);
            $maxPrice = (float) str_replace(',', '', $m[2]);
        }

        $minCc = null;
        $maxCc = null;
        if (preg_match('/under\s*(\d{2,4})\s*cc/', $text, $m)) {
            $maxCc = (int) $m[1];
        }
        if (preg_match('/(\d{2,4})\s*-\s*(\d{2,4})\s*cc/', $text, $m)) {
            $minCc = (int) $m[1];
            $maxCc = (int) $m[2];
        }
        if (preg_match('/(\d{2,4})\s*cc/', $text, $m) && $minCc === null && $maxCc === null) {
            $cc = (int) $m[1];
            $minCc = (int) max(50, $cc * 0.7);
            $maxCc = (int) ($cc * 1.3);
        }

        $keywords = collect(preg_split('/[^a-z0-9+]+/i', $text) ?: [])
            ->map(fn ($w) => mb_strtolower(trim($w)))
            ->filter(fn ($w) => strlen($w) > 2)
            ->unique()
            ->take(12)
            ->values()
            ->all();

        $summary = $prompt !== ''
            ? 'Matched your ride brief with community specs, ratings, and ownership signals.'
            : 'Showing strong community picks based on ratings and diversity.';

        return [
            'category' => $category,
            'brand' => null,
            'max_price' => $maxPrice,
            'min_price' => $minPrice,
            'max_cc' => $maxCc,
            'min_cc' => $minCc,
            'priorities' => $priorities,
            'keywords' => $keywords,
            'summary' => $summary,
            'source' => 'rules',
        ];
    }

    /**
     * @param  array<string,mixed>  $decoded
     * @return array{
     *     category:?string,
     *     brand:?string,
     *     max_price:?float,
     *     min_price:?float,
     *     max_cc:?int,
     *     min_cc:?int,
     *     priorities:array<string,float>,
     *     keywords:array<int,string>,
     *     summary:string,
     *     source:string
     * }
     */
    protected function normalize(array $decoded, string $prompt, string $source): array
    {
        $base = $this->ruleBased($prompt);
        $category = $decoded['category'] ?? null;
        if (! is_string($category) || ! array_key_exists($category, \App\Models\BikeReview::CATEGORIES)) {
            $category = $base['category'];
        }

        $priorities = $base['priorities'];
        if (isset($decoded['priorities']) && is_array($decoded['priorities'])) {
            foreach ($priorities as $key => $default) {
                if (isset($decoded['priorities'][$key]) && is_numeric($decoded['priorities'][$key])) {
                    $priorities[$key] = max(0, min(1, (float) $decoded['priorities'][$key]));
                }
            }
        }

        $keywords = $base['keywords'];
        if (isset($decoded['keywords']) && is_array($decoded['keywords'])) {
            $keywords = collect($decoded['keywords'])
                ->filter(fn ($k) => is_string($k) && $k !== '')
                ->map(fn ($k) => mb_strtolower(trim($k)))
                ->unique()
                ->take(12)
                ->values()
                ->all();
        }

        return [
            'category' => $category,
            'brand' => is_string($decoded['brand'] ?? null) ? trim($decoded['brand']) : $base['brand'],
            'max_price' => isset($decoded['max_price']) && is_numeric($decoded['max_price']) ? (float) $decoded['max_price'] : $base['max_price'],
            'min_price' => isset($decoded['min_price']) && is_numeric($decoded['min_price']) ? (float) $decoded['min_price'] : $base['min_price'],
            'max_cc' => isset($decoded['max_cc']) && is_numeric($decoded['max_cc']) ? (int) $decoded['max_cc'] : $base['max_cc'],
            'min_cc' => isset($decoded['min_cc']) && is_numeric($decoded['min_cc']) ? (int) $decoded['min_cc'] : $base['min_cc'],
            'priorities' => $priorities,
            'keywords' => $keywords,
            'summary' => is_string($decoded['summary'] ?? null) && trim($decoded['summary']) !== ''
                ? trim($decoded['summary'])
                : $base['summary'],
            'source' => $source,
        ];
    }
}
