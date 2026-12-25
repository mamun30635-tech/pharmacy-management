<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BangladeshMedicineCatalogSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('medicines')) {
            $this->command?->warn('medicines table not found.');
            return;
        }

        $jsonFile = base_path('database/data/medicines.json');
        if (!is_file($jsonFile)) {
            $this->command?->warn('database/data/medicines.json not found.');
            return;
        }

        $items = json_decode(file_get_contents($jsonFile), true);
        if (!is_array($items)) {
            $this->command?->error('Invalid medicines.json format.');
            return;
        }

        $columns = Schema::getColumnListing('medicines');
        $hasCol = fn(string $c) => in_array($c, $columns, true);

        $defaultCategoryId = Schema::hasTable('categories') ? DB::table('categories')->value('id') : null;
        $defaultSupplierId = Schema::hasTable('suppliers') ? DB::table('suppliers')->value('id') : null;

        $now = now();
        $inserted = 0;
        $updated = 0;
        $failed = 0;

        foreach ($items as $item) {
            if (empty($item['name'])) {
                continue;
            }

            $name = (string) $item['name'];
            $batch = (string) ($item['batch_no'] ?? 'AUTO-BATCH');
            $salePrice = (float) ($item['sale_price'] ?? 0);
            $stockQty = (int) ($item['stock_qty'] ?? 0);

            $data = [];
            if ($hasCol('name')) $data['name'] = $name;
            if ($hasCol('name_bn')) $data['name_bn'] = $item['name_bn'] ?? $name;
            if ($hasCol('name_en')) $data['name_en'] = $item['name_en'] ?? $name;
            if ($hasCol('generic_name')) $data['generic_name'] = $item['generic_name'] ?? '';
            if ($hasCol('batch_no')) $data['batch_no'] = $batch;
            if ($hasCol('sale_price')) $data['sale_price'] = $salePrice;
            if ($hasCol('price')) $data['price'] = $salePrice;
            if ($hasCol('unit_price')) $data['unit_price'] = $salePrice;
            if ($hasCol('purchase_price')) $data['purchase_price'] = round($salePrice * 0.8, 2);
            if ($hasCol('stock_qty')) $data['stock_qty'] = $stockQty;
            if ($hasCol('quantity')) $data['quantity'] = $stockQty;
            if ($hasCol('unit')) $data['unit'] = $item['unit'] ?? 'pcs';
            if ($hasCol('category_id') && $defaultCategoryId) $data['category_id'] = $defaultCategoryId;
            if ($hasCol('supplier_id') && $defaultSupplierId) $data['supplier_id'] = $defaultSupplierId;
            if ($hasCol('status')) $data['status'] = 1;
            if ($hasCol('is_active')) $data['is_active'] = 1;
            if ($hasCol('updated_at')) $data['updated_at'] = $now;

            try {
                $existing = DB::table('medicines')
                    ->where('name', $name)
                    ->when($hasCol('batch_no'), fn($q) => $q->where('batch_no', $batch))
                    ->first();

                if ($existing) {
                    DB::table('medicines')->where('id', $existing->id)->update($data);
                    $updated++;
                } else {
                    if ($hasCol('created_at')) {
                        $data['created_at'] = $now;
                    }
                    DB::table('medicines')->insert($data);
                    $inserted++;
                }
            } catch (\Throwable $e) {
                $failed++;
                $this->command?->error("Failed [{$name}]: " . $e->getMessage());
            }
        }

        $total = DB::table('medicines')->count();
        $this->command?->info("Seed summary => inserted={$inserted}, updated={$updated}, failed={$failed}, db_total={$total}");
    }
}
