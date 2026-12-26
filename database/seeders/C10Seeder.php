<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class C10Seeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('medicines')) {
            return;
        }

        $items = [
            ['code' => 'C10-001', 'name' => 'Napa Extra 665mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-002', 'name' => 'Seclo MUPS 20mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-003', 'name' => 'Maxpro MUPS 20mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-004', 'name' => 'Sergel MUPS 20mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-005', 'name' => 'Monas FX 10/120', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-006', 'name' => 'Montene 4mg Chewable', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-007', 'name' => 'Fexo 180mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-008', 'name' => 'Alatrol 5mg/5ml Syrup', 'company' => 'Batch C-10 Catalog', 'form' => 'Syrup', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-009', 'name' => 'Azith 250mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-010', 'name' => 'Ciprocin 250mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-011', 'name' => 'Cef-3 400mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-012', 'name' => 'Flagyl 200mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-013', 'name' => 'Filmet 200mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-014', 'name' => 'Taven 10mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-015', 'name' => 'Losar Plus 50/12.5', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-016', 'name' => 'Bizoran 5/40', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-017', 'name' => 'Amdocal Plus 5/50', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-018', 'name' => 'Esoral 40mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-019', 'name' => 'Losectil 40mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-020', 'name' => 'Pantonix 40mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-021', 'name' => 'Rabe 40mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-022', 'name' => 'Neoceptin R 300mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-023', 'name' => 'Calbo D 500/200', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-024', 'name' => 'CoralCal D', 'company' => 'Batch C-10 Catalog', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'C10-025', 'name' => 'Zimax 250mg', 'company' => 'Batch C-10 Catalog', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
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
