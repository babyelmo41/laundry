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
                'code' => 'SMD',
                'name' => 'Cabang Samarinda',
                'phone' => '0541-222222',
                'address' => 'Jl. Contoh No. 2, Samarinda',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(['code' => $branch['code']], $branch);
        }
    }
}
