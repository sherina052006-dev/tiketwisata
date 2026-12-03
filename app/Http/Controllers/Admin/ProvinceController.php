<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Province\UpdateProvinceRequest;
use App\Models\Province;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProvinceController extends Controller
{
    public function index(): View
    {
        $provinces = Province::query()
            ->withCount('destinations')
            ->orderBy('id')
            ->get();

        return view('admin.provinces.index', compact('provinces'));
    }

    public function edit(Province $province): View
    {
        return view('admin.provinces.edit', compact('province'));
    }

    public function update(UpdateProvinceRequest $request, Province $province): RedirectResponse
    {
        $data = $request->validated();

        $province->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'is_active' => (bool) ($data['is_active'] ?? false),
        ]);

        return redirect()
            ->route('admin.provinces.index')
            ->with('success', "Data provinsi {$province->name} berhasil diperbarui.");
    }
}
