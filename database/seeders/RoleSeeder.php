<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed the default system roles idempotently.
     */
    public function run(): void
    {
        $roles = [
            [
                'slug' => UserRole::ADMIN->value,
                'name' => 'System Administrator',
                'description' => 'Full platform access including user roles, catalog, orders, and inquiry management.',
            ],
            [
                'slug' => UserRole::STAFF->value,
                'name' => 'Operations & Dispatch Staff',
                'description' => 'Manages construction supply orders, inventory dispatch, and project quote follow-ups.',
            ],
            [
                'slug' => UserRole::CLIENT->value,
                'name' => 'Client / Contractor',
                'description' => 'Places construction material orders and submits project quote inquiries.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                [
                    'name' => $role['name'],
                    'description' => $role['description'],
                ]
            );
        }
    }
}
