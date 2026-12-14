<?php

namespace App\Services;

use App\Models\BranchServicePrice;
use App\Models\Service;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class PricingService
{
    /**
     * Get the effective price for a branch and service.
     * Branch price has priority over the central base price.
     */
    public function priceFor(
        int $branchId,
        int $serviceId,
        ?CarbonInterface $at = null,
    ): int {
        $at ??= Carbon::now();

        $branchPrice = BranchServicePrice::query()
            ->where('branch_id', $branchId)
            ->where('service_id', $serviceId)
            ->where('effective_from', '<=', $at)
            ->where(function ($query) use ($at): void {
                $query->whereNull('effective_until')
                    ->orWhere('effective_until', '>=', $at);
            })
            ->orderByDesc('effective_from')
            ->first();

        if ($branchPrice) {
            return (int) $branchPrice->price;
        }

        $service = Service::find($serviceId);

        return $service ? (int) $service->base_price : 0;
    }

    /**
     * Get effective prices for all active services in a branch.
     *
     * @return array<int, int>
     */
    public function allForBranch(
        int $branchId,
        ?CarbonInterface $at = null,
    ): array {
        $at ??= Carbon::now();
        $result = [];

        foreach (Service::where('is_active', true)->get() as $service) {
            $result[$service->id] = $this->priceFor($branchId, $service->id, $at);
        }

        return $result;
    }
}
