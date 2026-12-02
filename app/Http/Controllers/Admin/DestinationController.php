<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Destination\StoreDestinationRequest;
use App\Http\Requests\Destination\UpdateDestinationRequest;
use App\Models\Category;
use App\Models\Destination;
use App\Models\DestinationImage;
use App\Models\User;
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

        $destinations = Destination::query()
            ->with(['category'])
            ->withCount('bookings')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%"))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('admin.destinations.index', compact('destinations', 'categories', 'search', 'categoryId'));
    }

    public function create(): View
    {
        $categories = Category::query()->active()->orderBy('name')->get();

        return view('admin.destinations.create', compact('categories'));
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
            ->route('admin.destinations.index')
            ->with('success', "Destinasi {$destination->name} berhasil ditambahkan.");
    }

    public function edit(Destination $destination): View
    {
        $destination->load('images');
        $categories = Category::query()->active()->orderBy('name')->get();

        return view('admin.destinations.edit', compact('destination', 'categories'));
    }

    public function update(UpdateDestinationRequest $request, Destination $destination): RedirectResponse
    {
        $this->destinationService->update(
            $destination,
            $request->validated(),
            $request->file('image'),
            $request->file('gallery', []),
            true
        );

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', "Destinasi {$destination->name} berhasil diperbarui.");
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        if ($destination->bookings()->exists()) {
            return back()->withErrors([
                'destination' => 'Destinasi tidak dapat dihapus karena sudah memiliki pemesanan. Nonaktifkan statusnya sebagai gantinya.',
            ]);
        }

        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil dihapus.');
    }

    public function deleteImage(Destination $destination, DestinationImage $image): RedirectResponse
    {
        if ((int) $image->destination_id !== (int) $destination->id) {
            abort(403);
        }

        $this->destinationService->deleteImage($image);

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
