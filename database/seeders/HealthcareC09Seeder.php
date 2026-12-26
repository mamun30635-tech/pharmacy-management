<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HealthcareC09Seeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('medicines')) {
            return;
        }

        $items = [
            ['code' => 'HC-001', 'name' => 'Napa Extend 665mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-002', 'name' => 'Seclo 20mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-003', 'name' => 'Maxpro 20mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-004', 'name' => 'Sergel 20mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-005', 'name' => 'Monas 10mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-006', 'name' => 'Montene 10mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-007', 'name' => 'Fexo 120mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-008', 'name' => 'Alatrol 10mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-009', 'name' => 'Azith 500mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-010', 'name' => 'Ciprocin 500mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-011', 'name' => 'Cef-3 200mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-012', 'name' => 'Flagyl 400mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-013', 'name' => 'Filmet 400mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-014', 'name' => 'Taven 5mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-015', 'name' => 'Losar 50mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-016', 'name' => 'Bizoran 5/20', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-017', 'name' => 'Amdocal 5mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-018', 'name' => 'Esoral 20mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-019', 'name' => 'Losectil 20mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Capsule', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-020', 'name' => 'Pantonix 20mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-021', 'name' => 'Rabe 20mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-022', 'name' => 'Neoceptin R 150mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-023', 'name' => 'Calbo D', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-024', 'name' => 'CoralCal DX', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
            ['code' => 'HC-025', 'name' => 'Zimax 500mg', 'company' => 'Healthcare Pharmaceuticals Ltd.', 'form' => 'Tablet', 'stock' => 0, 'alert_qty' => 10],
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
            if ($hasAlert) $payload['alert_qty'] = $item['alert_qty'] ?? $item['alert'] ?? 10;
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
