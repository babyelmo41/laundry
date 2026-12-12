<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'owner', 'description' => 'Pemilik usaha, akses semua cabang'],
            ['name' => 'admin_cabang', 'description' => 'Admin operasional cabang'],
            ['name' => 'kasir', 'description' => 'Kasir dan penerimaan order'],
            ['name' => 'operator', 'description' => 'Operator produksi'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }
    }
}
