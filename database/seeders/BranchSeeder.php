<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            [
                'code' => 'BJM',
                'name' => 'Cabang Banjarmasin',
                'phone' => '0511-111111',
                'address' => 'Jl. Contoh No. 1, Banjarmasin',
            ],
            [
                'code' => 'BDJ',
                'name' => 'Cabang Banjarbaru',
                'phone' => '0511-222222',
                'address' => 'Jl. Contoh No. 2, Banjarbaru',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(['code' => $branch['code']], $branch);
        }
    }
}
