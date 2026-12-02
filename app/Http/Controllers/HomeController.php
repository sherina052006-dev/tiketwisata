<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->withCount(['destinations' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $featuredDestinations = Destination::query()
            ->with('category')
            ->active()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $recommendedDestinations = Destination::query()
            ->with('category')
            ->active()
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
            'featuredDestinations',
            'recommendedDestinations',
            'stats'
        ));
    }

    public function destinations(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categorySlug = trim((string) $request->string('category'));
        $location = trim((string) $request->string('location'));
        $sort = (string) $request->string('sort', 'popular');

        $query = Destination::query()
            ->with('category')
            ->active();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($location !== '') {
            $query->where('location', 'like', "%{$location}%");
        }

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
        $locations = Destination::query()->active()->select('location')->distinct()->orderBy('location')->pluck('location');

        return view('public.destinations.index', compact(
            'destinations',
            'categories',
            'locations',
            'search',
            'categorySlug',
            'location',
            'sort'
        ));
    }

    public function show(Destination $destination): View
    {
        if (! $destination->is_active) {
            abort(404);
        }

        $destination->load(['category', 'images', 'manager']);
        $defaultDate = now()->format('Y-m-d');
        $remainingQuota = $destination->remainingQuotaForDate($defaultDate);
        $ticketTerms = Setting::getValue('ticket_terms', '');

        $relatedDestinations = Destination::query()
            ->with('category')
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
}
