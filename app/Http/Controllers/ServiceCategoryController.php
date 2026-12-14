<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceCategoryController extends Controller
{
    public function index(): View
    {
        $this->authorizeMasterData();

        return view('service-categories.index', [
            'categories' => ServiceCategory::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        $this->authorizeMasterData();

        return view('service-categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeMasterData();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:service_categories,name'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        ServiceCategory::create($data);

        return to_route('service-categories.index')->with('success', 'Kategori layanan berhasil dibuat.');
    }

    public function edit(ServiceCategory $serviceCategory): View
    {
        $this->authorizeMasterData();

        return view('service-categories.edit', ['category' => $serviceCategory]);
    }

    public function update(Request $request, ServiceCategory $serviceCategory): RedirectResponse
    {
        $this->authorizeMasterData();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:service_categories,name,'.$serviceCategory->id],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');
        $serviceCategory->update($data);

        return to_route('service-categories.index')->with('success', 'Kategori layanan diperbarui.');
    }

    public function destroy(ServiceCategory $serviceCategory): RedirectResponse
    {
        $this->authorizeMasterData();

        if ($serviceCategory->services()->exists()) {
            return back()->with('error', 'Kategori masih dipakai layanan. Nonaktifkan saja.');
        }

        $serviceCategory->delete();

        return back()->with('success', 'Kategori layanan dihapus.');
    }

    private function authorizeMasterData(): void
    {
        abort_unless(in_array(auth()->user()?->role?->name, ['owner', 'admin_cabang'], true), 403);
    }
}
