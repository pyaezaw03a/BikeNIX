@extends('layouts.app')

@section('title', 'Compare Motorcycles — BikeNix')

@section('content')
<div class="container page-hero">
    <div class="eyebrow">Side by side</div>
    <h1>Compare Bikes</h1>
    <p class="muted">Compare up to 3 different motorcycles — specs, price, and rider ratings.</p>
</div>

<section class="section" style="padding-top:0;">
    <div class="container">
        @error('compare')
            <div class="flash">{{ $message }}</div>
        @enderror
        @if (session('success'))
            <div class="flash" style="border-color:rgba(46,160,67,.45);">{{ session('success') }}</div>
        @endif

        <form class="panel compare-picker" method="GET" action="{{ route('compare.index') }}" data-compare-form>
            <div class="form-grid">
                @for ($i = 0; $i < 3; $i++)
                    <div class="field">
                        <label>Bike {{ $i + 1 }}{{ $i === 0 ? ' *' : '' }}</label>
                        <select name="pick[]" data-compare-select>
                            <option value="">Select a bike</option>
                            @foreach ($catalog as $bike)
                                <option value="{{ $bike->id }}" @selected(($ids[$i] ?? null) == $bike->id)>
                                    {{ $bike->bike_name }} {{ $bike->brand ? '('.$bike->brand.')' : '' }} · {{ number_format($bike->rating,1) }}/5
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endfor
            </div>
            <p class="muted" data-compare-hint style="margin:.85rem 0 0;display:none;color:#ffb4b0;"></p>
            <div style="margin-top:1rem;display:flex;gap:.6rem;flex-wrap:wrap;">
                <button class="btn btn-primary" type="submit">Compare</button>
                <a class="btn btn-ghost" href="{{ route('compare.index') }}">Clear</a>
            </div>
        </form>

        @if ($selected->count() >= 2)
            <div class="panel" style="margin-top:1.2rem;overflow-x:auto;">
                <table class="table compare-table">
                    <thead>
                        <tr>
                            <th>Spec</th>
                            @foreach ($selected as $bike)
                                <th>
                                    <a href="{{ route('reviews.show', $bike->slug) }}" style="color:var(--text);">{{ $bike->bike_name }}</a>
                                    <div class="media-frame compare-thumb" style="margin-top:.6rem;">
                                        <img src="{{ $bike->displayImage() }}" alt="{{ $bike->bike_name }}">
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $label => $resolver)
                            <tr>
                                <td>{{ $label }}</td>
                                @foreach ($selected as $bike)
                                    <td>{{ $resolver($bike) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                        <tr>
                            <td>Pros</td>
                            @foreach ($selected as $bike)
                                <td>
                                    @forelse ($bike->pros ?? [] as $pro)
                                        <span class="list-chip">{{ $pro }}</span>
                                    @empty
                                        —
                                    @endforelse
                                </td>
                            @endforeach
                        </tr>
                        <tr>
                            <td>Cons</td>
                            @foreach ($selected as $bike)
                                <td>
                                    @forelse ($bike->cons ?? [] as $con)
                                        <span class="list-chip">{{ $con }}</span>
                                    @empty
                                        —
                                    @endforelse
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        @elseif ($selected->count() === 1)
            <div class="panel" style="margin-top:1.2rem;">
                <p class="muted" style="margin:0;">Select at least one more bike to compare with <strong>{{ $selected->first()->bike_name }}</strong>.</p>
            </div>
        @else
            <div class="panel" style="margin-top:1.2rem;">
                <p class="muted" style="margin:0;">Pick different bikes above, or tap <strong>Compare</strong> on any bike card.</p>
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.querySelector('[data-compare-form]');
    if (!form) return;

    const selects = [...form.querySelectorAll('[data-compare-select]')];
    const hint = form.querySelector('[data-compare-hint]');

    function selectedValues(except) {
        return selects
            .filter((el) => el !== except)
            .map((el) => el.value)
            .filter(Boolean);
    }

    function syncDisabledOptions() {
        selects.forEach((select) => {
            const taken = new Set(selectedValues(select));
            [...select.options].forEach((option) => {
                if (!option.value) {
                    option.disabled = false;
                    return;
                }
                option.disabled = taken.has(option.value) && option.value !== select.value;
            });
        });
    }

    selects.forEach((select) => {
        select.addEventListener('change', () => {
            if (hint) {
                hint.style.display = 'none';
                hint.textContent = '';
            }
            syncDisabledOptions();
        });
    });
    syncDisabledOptions();

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const picks = selects.map((s) => s.value).filter(Boolean);
        const unique = [...new Set(picks)];

        if (picks.length !== unique.length) {
            if (hint) {
                hint.textContent = 'You already selected that bike. Choose a different one.';
                hint.style.display = 'block';
            }
            return;
        }

        const url = new URL(form.action);
        if (unique.length) url.searchParams.set('bikes', unique.slice(0, 3).join(','));
        window.location = url.toString();
    });
})();
</script>
@endpush
