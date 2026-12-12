<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owner = Role::where('name', 'owner')->firstOrFail();
        $admin = Role::where('name', 'admin_cabang')->firstOrFail();
        $kasir = Role::where('name', 'kasir')->firstOrFail();
        $operator = Role::where('name', 'operator')->firstOrFail();

        $bjm = Branch::where('code', 'BJM')->firstOrFail();
        $bdj = Branch::where('code', 'BDJ')->firstOrFail();

        $users = [
            [
                'name' => 'Pemilik Usaha',
                'email' => 'owner@laundry.test',
                'role_id' => $owner->id,
                'branches' => [
                    [$bjm->id, true],
                    [$bdj->id, false],
                ],
            ],
            [
                'name' => 'Admin Banjarmasin',
                'email' => 'admin.bjm@laundry.test',
                'role_id' => $admin->id,
                'branches' => [[$bjm->id, true]],
            ],
            [
                'name' => 'Kasir Banjarmasin',
                'email' => 'kasir.bjm@laundry.test',
                'role_id' => $kasir->id,
                'branches' => [[$bjm->id, true]],
            ],
            [
                'name' => 'Kasir Banjarbaru',
                'email' => 'kasir.bdj@laundry.test',
                'role_id' => $kasir->id,
                'branches' => [[$bdj->id, true]],
            ],
            [
                'name' => 'Operator Banjarmasin',
                'email' => 'operator.bjm@laundry.test',
                'role_id' => $operator->id,
                'branches' => [[$bjm->id, true]],
            ],
        ];

        foreach ($users as $data) {
            $branches = $data['branches'];
            unset($data['branches']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => Hash::make('password'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ])
            );

            $pivot = [];
            foreach ($branches as [$branchId, $isDefault]) {
                $pivot[$branchId] = ['is_default' => $isDefault];
            }
            $user->branches()->sync($pivot);
        }
    }
}
