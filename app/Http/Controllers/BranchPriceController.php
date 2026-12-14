<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BranchPriceController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeMasterData();
        $branchId = $request->integer('branch_id') ?: session('active_branch_id');
        $this->authorizeBranchAccess($branchId);

        $branches = auth()->user()->isOwner()
            ? Branch::where('is_active', true)->orderBy('name')->get()
            : auth()->user()->branches()->where('branches.is_active', true)->orderBy('name')->get();

        return view('branch-prices.index', [
            'prices' => BranchServicePrice::with(['branch', 'service'])
                ->when($branchId, fn ($query) => $query->where('branch_id', $branchId))
                ->orderByDesc('effective_from')->paginate(20)->withQueryString(),
            'branches' => $branches,
            'selectedBranchId' => $branchId,
        ]);
    }

    public function create(): View
    {
        $this->authorizeMasterData();

        return view('branch-prices.create', [
            'branches' => $this->accessibleBranches(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeMasterData();
        $data = $this->validated($request);
        $this->authorizeBranchAccess((int) $data['branch_id']);
        BranchServicePrice::create($data);

        return to_route('branch-prices.index', ['branch_id' => $data['branch_id']])->with('success', 'Harga cabang dibuat.');
    }

    public function edit(BranchServicePrice $branchPrice): View
    {
        $this->authorizeMasterData();
        $this->authorizeBranchAccess($branchPrice->branch_id);

        return view('branch-prices.edit', [
            'price' => $branchPrice,
            'branches' => $this->accessibleBranches(),
            'services' => Service::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, BranchServicePrice $branchPrice): RedirectResponse
    {
        $this->authorizeMasterData();
        $data = $this->validated($request, $branchPrice);
        $this->authorizeBranchAccess((int) $data['branch_id']);
        $branchPrice->update($data);

        return to_route('branch-prices.index', ['branch_id' => $data['branch_id']])->with('success', 'Harga cabang diperbarui.');
    }

    public function destroy(BranchServicePrice $branchPrice): RedirectResponse
    {
        $this->authorizeMasterData();
        $this->authorizeBranchAccess($branchPrice->branch_id);
        $branchId = $branchPrice->branch_id;
        $branchPrice->delete();

        return to_route('branch-prices.index', ['branch_id' => $branchId])->with('success', 'Harga cabang dihapus. Harga pusat akan dipakai.');
    }

    private function validated(Request $request, ?BranchServicePrice $price = null): array
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'service_id' => ['required', 'exists:services,id'],
            'price' => ['required', 'integer', 'min:0'],
            'effective_from' => ['required', 'date'],
            'effective_until' => ['nullable', 'date', 'after_or_equal:effective_from'],
        ]);

        $from = Carbon::parse($data['effective_from']);
        $until = ! empty($data['effective_until']) ? Carbon::parse($data['effective_until']) : null;
        $overlap = BranchServicePrice::query()
            ->where('branch_id', $data['branch_id'])
            ->where('service_id', $data['service_id'])
            ->when($price, fn ($query) => $query->where('id', '<>', $price->id))
            ->where('effective_from', '<=', $until ?? Carbon::create(9999, 12, 31))
            ->where(function ($query) use ($from): void {
                $query->whereNull('effective_until')->orWhere('effective_until', '>=', $from);
            })->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'effective_from' => 'Rentang harga cabang tumpang tindih. Gunakan rentang waktu berbeda.',
            ]);
        }

        return $data;
    }

    private function accessibleBranches()
    {
        return auth()->user()->isOwner()
            ? Branch::where('is_active', true)->orderBy('name')->get()
            : auth()->user()->branches()->where('branches.is_active', true)->orderBy('name')->get();
    }

    private function authorizeBranchAccess(int $branchId): void
    {
        abort_unless(auth()->user()?->hasBranchAccess($branchId), 403);
    }

    private function authorizeMasterData(): void
    {
        abort_unless(in_array(auth()->user()?->role?->name, ['owner', 'admin_cabang'], true), 403);
    }
}
