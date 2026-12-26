<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MasterCatalogFinalSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('medicines')) {
            return;
        }

        // Run all discovered catalog seeders idempotently
        $this->call(\Database\Seeders\BangladeshMedicineCatalogSeeder::class);
        $this->call(\Database\Seeders\C10Seeder::class);
        $this->call(\Database\Seeders\C11Seeder::class);
        $this->call(\Database\Seeders\HealthcareC09Seeder::class);
        $this->call(\Database\Seeders\MedicineSeeder::class);

        // Ensure null stock defaults to 0 for clean inventory reconciliation
        if (Schema::hasColumn('medicines', 'stock')) {
            DB::table('medicines')->whereNull('stock')->update(['stock' => 0]);
        }
    }
}
