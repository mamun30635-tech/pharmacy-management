<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class C11Seeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('medicines')) {
            return;
        }

        $items = [
            ['code' => 'C11-001', 'name' => 'Napa Rapid 500mg', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-002', 'name' => 'Seclo 40mg Capsule', 'company' => 'Batch C-11 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-003', 'name' => 'Maxpro 40mg Capsule', 'company' => 'Batch C-11 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-004', 'name' => 'Sergel 40mg Capsule', 'company' => 'Batch C-11 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-005', 'name' => 'Monas 5mg Chewable', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-006', 'name' => 'Montene 5mg Chewable', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-007', 'name' => 'Fexo 60mg', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-008', 'name' => 'Alatrol 10mg Tab', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-009', 'name' => 'Azith 500mg Susp', 'company' => 'Batch C-11 Catalog', 'form' => 'Suspension', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-010', 'name' => 'Ciprocin 750mg', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-011', 'name' => 'Cef-3 100mg/5ml', 'company' => 'Batch C-11 Catalog', 'form' => 'Suspension', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-012', 'name' => 'Flagyl 400mg Tab', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-013', 'name' => 'Filmet 200mg/5ml', 'company' => 'Batch C-11 Catalog', 'form' => 'Suspension', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-014', 'name' => 'Taven 5mg/5ml', 'company' => 'Batch C-11 Catalog', 'form' => 'Syrup', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-015', 'name' => 'Losar 25mg', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-016', 'name' => 'Bizoran 10/40', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-017', 'name' => 'Amdocal 10mg', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-018', 'name' => 'Esoral 20mg Tab', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-019', 'name' => 'Losectil 20mg Tab', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-020', 'name' => 'Pantonix 40mg IV', 'company' => 'Batch C-11 Catalog', 'form' => 'Injection', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-021', 'name' => 'Rabe 20mg Tab', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-022', 'name' => 'Neoceptin R 75mg/5ml', 'company' => 'Batch C-11 Catalog', 'form' => 'Syrup', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-023', 'name' => 'Calbo D Chewable', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-024', 'name' => 'CoralCal DX Plus', 'company' => 'Batch C-11 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C11-025', 'name' => 'Zimax 200mg/5ml', 'company' => 'Batch C-11 Catalog', 'form' => 'Suspension', 'stock' => 0, 'alert_qty' => 10],
        ];

        $hasCode = Schema::hasColumn('medicines', 'code');
        $hasCompany = Schema::hasColumn('medicines', 'company');
        $hasForm = Schema::hasColumn('medicines', 'form');
        $hasStock = Schema::hasColumn('medicines', 'stock');
        $hasAlert = Schema::hasColumn('medicines', 'alert_qty');
        $hasCreated = Schema::hasColumn('medicines', 'created_at');
        $hasUpdated = Schema::hasColumn('medicines', 'updated_at');

        foreach ($items as $item) {
            $payload = ['name' => $item['name']];
            if ($hasCode) $payload['code'] = $item['code'];
            if ($hasCompany) $payload['company'] = $item['company'];
            if ($hasForm) $payload['form'] = $item['form'];
            if ($hasStock) $payload['stock'] = $item['stock'];
            if ($hasAlert) $payload['alert_qty'] = $item['alert_qty'] ?? 10;
            if ($hasUpdated) $payload['updated_at'] = now();

            if ($hasCode) {
                $exists = DB::table('medicines')->where('code', $item['code'])->exists();
                if ($exists) {
                    DB::table('medicines')->where('code', $item['code'])->update($payload);
                } else {
                    if ($hasCreated) $payload['created_at'] = now();
                    DB::table('medicines')->insert($payload);
                }
            } else {
                $exists = DB::table('medicines')->where('name', $item['name'])->exists();
                if (!$exists) {
                    if ($hasCreated) $payload['created_at'] = now();
                    DB::table('medicines')->insert($payload);
                }
            }
        }
    }
}
