<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Province;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $provinceSlug = trim((string) $request->string('province'));
        $categorySlug = trim((string) $request->string('category'));
        $hasFilter = $search !== '' || $provinceSlug !== '' || $categorySlug !== '';

        $categories = Category::query()
            ->active()
            ->withCount(['destinations' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $provinces = Province::query()
            ->active()
            ->orderBy('id')
            ->get();

        $filteredQuery = Destination::query()
            ->with(['category', 'province'])
            ->active();

        $this->applyFilters($filteredQuery, $search, $provinceSlug, $categorySlug);

        $featuredDestinations = (clone $filteredQuery)
            ->when(! $hasFilter, fn (Builder $q) => $q->featured())
            ->latest()
            ->take(6)
            ->get();

        $recommendedDestinations = (clone $filteredQuery)
            ->withCount(['bookings' => fn ($q) => $q->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED])])
            ->orderByDesc('bookings_count')
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'destinations' => Destination::query()->active()->count(),
            'categories' => Category::query()->active()->count(),
            'visitors' => (int) Booking::query()
                ->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED])
                ->sum('quantity'),
        ];

        return view('public.home', compact(
            'categories',
            'provinces',
            'featuredDestinations',
            'recommendedDestinations',
            'stats',
            'search',
            'provinceSlug',
            'categorySlug',
            'hasFilter'
        ));
    }

    public function destinations(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categorySlug = trim((string) $request->string('category'));
        $provinceSlug = trim((string) $request->string('province'));
        $location = trim((string) $request->string('location'));
        $sort = (string) $request->string('sort', 'popular');

        $query = Destination::query()
            ->with(['category', 'province'])
            ->active();

        $this->applyFilters($query, $search, $provinceSlug, $categorySlug, $location);

        match ($sort) {
            'price_asc' => $query->orderBy('ticket_price', 'asc'),
            'price_desc' => $query->orderBy('ticket_price', 'desc'),
            'newest' => $query->latest(),
            default => $query->withCount(['bookings' => fn ($q) => $q->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED])])
                ->orderByDesc('is_featured')
                ->orderByDesc('bookings_count')
                ->latest(),
        };

        $destinations = $query->paginate(9)->withQueryString();
        $categories = Category::query()->active()->orderBy('name')->get();
        $provinces = Province::query()->active()->orderBy('id')->get();
        $locations = Destination::query()->active()->select('location')->distinct()->orderBy('location')->pluck('location');

        return view('public.destinations.index', compact(
            'destinations',
            'categories',
            'provinces',
            'locations',
            'search',
            'categorySlug',
            'provinceSlug',
            'location',
            'sort'
        ));
    }

    public function show(Destination $destination): View
    {
        if (! $destination->is_active) {
            abort(404);
        }

        $destination->load(['category', 'province', 'images', 'manager']);
        $defaultDate = now()->format('Y-m-d');
        $remainingQuota = $destination->remainingQuotaForDate($defaultDate);
        $ticketTerms = Setting::getValue('ticket_terms', '');

        $relatedDestinations = Destination::query()
            ->with(['category', 'province'])
            ->active()
            ->where('category_id', $destination->category_id)
            ->whereKeyNot($destination->id)
            ->take(3)
            ->get();

        return view('public.destinations.show', compact(
            'destination',
            'defaultDate',
            'remainingQuota',
            'ticketTerms',
            'relatedDestinations'
        ));
    }

    public function quota(Request $request, Destination $destination): JsonResponse
    {
        if (! $destination->is_active) {
            return response()->json(['message' => 'Destinasi tidak aktif.'], 404);
        }

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $remaining = $destination->remainingQuotaForDate($validated['date']);

        return response()->json([
            'date' => $validated['date'],
            'daily_quota' => $destination->daily_quota,
            'remaining_quota' => $remaining,
            'unit_price' => $destination->ticket_price,
        ]);
    }

    private function applyFilters(
        Builder $query,
        string $search,
        string $provinceSlug,
        string $categorySlug,
        string $location = ''
    ): void {
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->whereLike('name', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('location', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('description', "%{$search}%", caseSensitive: false)
                    ->orWhereHas('province', fn (Builder $pq) => $pq->whereLike('name', "%{$search}%", caseSensitive: false));
            });
        }

        if ($provinceSlug !== '') {
            $query->filterByProvince($provinceSlug);
        }

        if ($categorySlug !== '') {
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
        }

        if ($location !== '') {
            $query->where('location', 'like', "%{$location}%");
        }
    }
}
