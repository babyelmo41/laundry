<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use Illuminate\Database\Seeder;

class BranchServicePriceSeeder extends Seeder
{
    public function run(): void
    {
        $smd = Branch::where('code', 'SMD')->first();

        if (! $smd) {
            return;
        }

        $effectiveFrom = now()->subDay()->startOfDay();

        foreach ([
            ['code' => 'KIL-CS', 'price' => 8800],
            ['code' => 'SPT-DC', 'price' => 40000],
        ] as $row) {
            $service = Service::where('code', $row['code'])->first();

            if ($service) {
                BranchServicePrice::updateOrCreate(
                    [
                        'branch_id' => $smd->id,
                        'service_id' => $service->id,
                        'effective_from' => $effectiveFrom,
                    ],
                    [
                        'price' => $row['price'],
                        'effective_until' => null,
                    ],
                );
            }
        }
    }
}
