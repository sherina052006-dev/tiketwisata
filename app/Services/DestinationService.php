<?php

namespace App\Services;

use App\Models\Destination;
use App\Models\DestinationImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DestinationService
{
    public function parseFacilities(?string $facilitiesText): array
    {
        if (! $facilitiesText) {
            return [];
        }

        $items = preg_split('/[\r\n,]+/', $facilitiesText) ?: [];

        return array_values(array_unique(array_filter(array_map('trim', $items))));
    }

    public function store(array $data, ?UploadedFile $mainImage = null, array $galleryFiles = [], ?int $forcedManagerId = null): Destination
    {
        return DB::transaction(function () use ($data, $mainImage, $galleryFiles, $forcedManagerId) {
            $imagePath = $mainImage ? $this->storePublicImage($mainImage) : null;

            $destination = Destination::create([
                'category_id' => $data['category_id'],
                'province_id' => $data['province_id'],
                'manager_id' => $forcedManagerId ?? ($data['manager_id'] ?? null),
                'name' => $data['name'],
                'slug' => $this->generateUniqueSlug($data['name']),
                'location' => $data['location'],
                'address' => $data['address'] ?? null,
                'description' => $data['description'],
                'facilities' => $this->parseFacilities($data['facilities_text'] ?? null),
                'ticket_price' => (int) $data['ticket_price'],
                'daily_quota' => (int) $data['daily_quota'],
                'opening_hours' => $data['opening_hours'] ?? null,
                'image' => $imagePath,
                'is_featured' => (bool) ($data['is_featured'] ?? false),
                'is_active' => array_key_exists('is_active', $data) ? (bool) $data['is_active'] : true,
            ]);

            $this->storeGallery($destination, $galleryFiles);

            return $destination;
        });
    }

    public function update(Destination $destination, array $data, ?UploadedFile $mainImage = null, array $galleryFiles = [], bool $allowManagerAndFeatured = false): Destination
    {
        return DB::transaction(function () use ($destination, $data, $mainImage, $galleryFiles, $allowManagerAndFeatured) {
            $payload = [
                'category_id' => $data['category_id'],
                'province_id' => $data['province_id'],
                'name' => $data['name'],
                'location' => $data['location'],
                'address' => $data['address'] ?? null,
                'description' => $data['description'],
                'facilities' => $this->parseFacilities($data['facilities_text'] ?? null),
                'ticket_price' => (int) $data['ticket_price'],
                'daily_quota' => (int) $data['daily_quota'],
                'opening_hours' => $data['opening_hours'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? false),
            ];

            if ($destination->name !== $data['name']) {
                $payload['slug'] = $this->generateUniqueSlug($data['name'], $destination->id);
            }

            if ($allowManagerAndFeatured) {
                if (array_key_exists('manager_id', $data)) {
                    $payload['manager_id'] = $data['manager_id'] ?: null;
                }
                $payload['is_featured'] = (bool) ($data['is_featured'] ?? false);
            }

            if ($mainImage) {
                if ($destination->image && ! Str::startsWith($destination->image, ['http://', 'https://', 'images/'])) {
                    Storage::disk('public')->delete($destination->image);
                }
                $payload['image'] = $this->storePublicImage($mainImage);
            }

            $destination->update($payload);
            $this->storeGallery($destination, $galleryFiles);

            return $destination->fresh();
        });
    }

    public function deleteImage(DestinationImage $image): void
    {
        if ($image->image_path && ! Str::startsWith($image->image_path, ['http://', 'https://', 'images/'])) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();
    }

    private function storeGallery(Destination $destination, array $galleryFiles): void
    {
        $maxOrder = (int) $destination->images()->max('sort_order');

        foreach ($galleryFiles as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }
            $maxOrder++;
            DestinationImage::create([
                'destination_id' => $destination->id,
                'image_path' => $this->storePublicImage($file, 'destinations/gallery'),
                'sort_order' => $maxOrder,
            ]);
        }
    }

    private function storePublicImage(UploadedFile $file, string $folder = 'destinations'): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');

        return $file->storeAs($folder, Str::uuid()->toString().'.'.$ext, 'public');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (Destination::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
