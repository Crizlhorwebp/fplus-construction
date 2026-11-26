<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed initial F+ Construction accounts idempotently.
     */
    public function run(): void
    {
        $roleIds = Role::pluck('id', 'slug');

        $accounts = [
            [
                'email' => 'admin@fplus.ph',
                'name' => 'F+ System Administrator',
                'role' => UserRole::ADMIN,
                'phone' => '+63 918 933 8813',
                'company_name' => 'F+ Construction',
                'address' => 'Brgy. Ermita, Dumangas, Iloilo 5006',
            ],
            [
                'email' => 'staff@fplus.ph',
                'name' => 'F+ Operations Staff',
                'role' => UserRole::STAFF,
                'phone' => '+63 917 555 1234',
                'company_name' => 'F+ Construction',
                'address' => 'Brgy. Ermita, Dumangas, Iloilo 5006',
            ],
            [
                'email' => 'client@fplus.ph',
                'name' => 'Juan Dela Cruz',
                'role' => UserRole::CLIENT,
                'phone' => '+63 908 782 7867',
                'company_name' => 'Panay Builders Co.',
                'address' => 'Iloilo City, Iloilo',
            ],
        ];

        foreach ($accounts as $account) {
            $roleEnum = $account['role'];

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                    'role' => $roleEnum,
                    'role_id' => $roleIds[$roleEnum->value] ?? null,
                    'phone' => $account['phone'],
                    'company_name' => $account['company_name'],
                    'address' => $account['address'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
