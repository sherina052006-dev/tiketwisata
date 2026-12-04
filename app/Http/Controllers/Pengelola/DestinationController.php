<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\Destination\StoreDestinationRequest;
use App\Http\Requests\Destination\UpdateDestinationRequest;
use App\Models\Category;
use App\Models\Destination;
use App\Models\DestinationImage;
use App\Models\Province;
use App\Services\DestinationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function __construct(private readonly DestinationService $destinationService)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categoryId = $request->integer('category_id');
        $provinceId = $request->integer('province_id');

        $destinations = Destination::query()
            ->with(['category', 'province'])
            ->withCount('bookings')
            ->where('manager_id', $request->user()->id)
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->whereLike('name', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('location', "%{$search}%", caseSensitive: false)
                    ->orWhereHas('province', fn ($pq) => $pq->whereLike('name', "%{$search}%", caseSensitive: false));
            }))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($provinceId, fn ($q) => $q->where('province_id', $provinceId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $provinces = Province::query()->orderBy('id')->get();

        return view('pengelola.destinations.index', compact(
            'destinations',
            'categories',
            'provinces',
            'search',
            'categoryId',
            'provinceId'
        ));
    }

    public function create(): View
    {
        $categories = Category::query()->active()->orderBy('name')->get();
        $provinces = Province::query()->active()->orderBy('id')->get();

        return view('pengelola.destinations.create', compact('categories', 'provinces'));
    }

    public function store(StoreDestinationRequest $request): RedirectResponse
    {
        $destination = $this->destinationService->store(
            $request->validated(),
            $request->file('image'),
            $request->file('gallery', []),
            $request->user()->id
        );

        return redirect()
            ->route('pengelola.destinations.index')
            ->with('success', "Destinasi {$destination->name} berhasil ditambahkan.");
    }

    public function edit(Request $request, Destination $destination): View
    {
        $this->authorizeOwner($request, $destination);

        $destination->load('images');
        $categories = Category::query()->active()->orderBy('name')->get();
        $provinces = Province::query()
            ->where(fn ($q) => $q->where('is_active', true)->orWhere('id', $destination->province_id))
            ->orderBy('id')
            ->get();

        return view('pengelola.destinations.edit', compact('destination', 'categories', 'provinces'));
    }

    public function update(UpdateDestinationRequest $request, Destination $destination): RedirectResponse
    {
        $this->authorizeOwner($request, $destination);

        $this->destinationService->update(
            $destination,
            $request->validated(),
            $request->file('image'),
            $request->file('gallery', []),
            false
        );

        return redirect()
            ->route('pengelola.destinations.index')
            ->with('success', "Destinasi {$destination->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Destination $destination): RedirectResponse
    {
        $this->authorizeOwner($request, $destination);

        if ($destination->bookings()->exists()) {
            return back()->withErrors([
                'destination' => 'Destinasi tidak dapat dihapus karena sudah memiliki pemesanan. Nonaktifkan statusnya sebagai gantinya.',
            ]);
        }

        $destination->delete();

        return redirect()
            ->route('pengelola.destinations.index')
            ->with('success', 'Destinasi wisata berhasil dihapus.');
    }

    public function deleteImage(Request $request, Destination $destination, DestinationImage $image): RedirectResponse
    {
        $this->authorizeOwner($request, $destination);

        if ((int) $image->destination_id !== (int) $destination->id) {
            abort(403);
        }

        $this->destinationService->deleteImage($image);

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function authorizeOwner(Request $request, Destination $destination): void
    {
        if ((int) $destination->manager_id !== (int) $request->user()->id) {
            abort(403);
        }
    }
}
