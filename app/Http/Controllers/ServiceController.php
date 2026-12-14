<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeMasterData();
        $services = Service::with('category')
            ->when($request->input('q'), function ($query, $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%");
                });
            })
            ->when($request->input('category_id'), fn ($query, $id) => $query->where('category_id', $id))
            ->orderBy('category_id')->orderBy('name')->paginate(20)->withQueryString();

        return view('services.index', [
            'services' => $services,
            'categories' => ServiceCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeMasterData();

        return view('services.create', ['categories' => ServiceCategory::where('is_active', true)->orderBy('sort_order')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeMasterData();
        Service::create($this->validated($request));

        return to_route('services.index')->with('success', 'Layanan berhasil dibuat.');
    }

    public function edit(Service $service): View
    {
        $this->authorizeMasterData();

        return view('services.edit', ['service' => $service, 'categories' => ServiceCategory::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $this->authorizeMasterData();
        $service->update($this->validated($request, $service));

        return to_route('services.index')->with('success', 'Layanan diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->authorizeMasterData();
        $service->delete();

        return back()->with('success', 'Layanan dihapus.');
    }

    private function validated(Request $request, ?Service $service = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:service_categories,id'],
            'code' => ['required', 'string', 'max:40', 'unique:services,code,'.($service?->id ?? 'NULL')],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'in:'.implode(',', Service::UNITS)],
            'base_price' => ['required', 'integer', 'min:0'],
            'minimum_quantity' => ['required', 'numeric', 'min:0'],
            'quantity_step' => ['required', 'numeric', 'min:0.001'],
            'estimated_hours' => ['required', 'integer', 'min:1'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function authorizeMasterData(): void
    {
        abort_unless(in_array(auth()->user()?->role?->name, ['owner', 'admin_cabang'], true), 403);
    }
}
