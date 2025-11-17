<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $permissions = [
            ['url' => '/dashboard', 'label' => 'Dashboard','role_ids' => json_encode([1])],
            ['url' => '/admin/customers', 'label' => 'Customer', 'role_ids' => json_encode([1, 2])],
            ['url' => '/admin/products','label' => 'Product','role_ids' => json_encode([1, 2])],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['url' => $permission['url']],
                ['label' => $permission['label']],
                ['role_ids' => $permission['role_ids']]
            );
        }
    }
}
