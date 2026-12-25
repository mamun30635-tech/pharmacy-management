<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('users')) {
            $this->command?->error('users table not found.');
            return;
        }

        // Safely add username & role columns if missing
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('staff')->after('email');
            }
            if (!Schema::hasColumn('users', 'permissions')) {
                $table->json('permissions')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('permissions');
            }
        });

        if (Schema::hasColumn('users', 'role')) {
            DB::statement("ALTER TABLE users MODIFY role VARCHAR(50) NOT NULL DEFAULT 'staff'");
        }

        $now = now();

        $accounts = [
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'email' => 'superadmin@polar-saddlebrown-barracuda-07.hostingersite.com',
                'role' => 'super_admin',
                'permissions' => ['*'],
                'password' => 'SuperAdmin@2026#',
            ],
            [
                'name' => 'Shop Admin',
                'username' => 'admin',
                'email' => 'admin@polar-saddlebrown-barracuda-07.hostingersite.com',
                'role' => 'admin',
                'permissions' => [
                    'medicines.view', 'medicines.create', 'medicines.edit', 'medicines.delete',
                    'categories.manage', 'sales.manage', 'purchases.manage',
                    'customers.manage', 'suppliers.manage', 'reports.view', 'users.view'
                ],
                'password' => 'Admin@2026#',
            ],
            [
                'name' => 'Sales Staff',
                'username' => 'staff',
                'email' => 'staff@polar-saddlebrown-barracuda-07.hostingersite.com',
                'role' => 'staff',
                'permissions' => [
                    'medicines.view', 'sales.create', 'sales.view', 'customers.view', 'customers.create'
                ],
                'password' => 'Staff@2026#',
            ],
        ];

        foreach ($accounts as $acc) {
            $payload = [
                'name' => $acc['name'],
                'username' => $acc['username'],
                'role' => $acc['role'],
                'permissions' => json_encode($acc['permissions']),
                'is_active' => true,
                'password' => Hash::make($acc['password']),
                'updated_at' => $now,
            ];

            $existing = DB::table('users')
                ->where('email', $acc['email'])
                ->orWhere('username', $acc['username'])
                ->first();

            if ($existing) {
                DB::table('users')->where('id', $existing->id)->update($payload);
                $this->command?->info("Updated [{$acc['role']}]: {$acc['username']} / {$acc['email']}");
            } else {
                $payload['email'] = $acc['email'];
                $payload['created_at'] = $now;
                DB::table('users')->insert($payload);
                $this->command?->info("Created [{$acc['role']}]: {$acc['username']} / {$acc['email']}");
            }
        }
    }
}
