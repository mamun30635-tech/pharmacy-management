<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ImportMedicinesJson extends Command
{
    protected $signature = 'medicines:import {path=database/data/medicines.json}';
    protected $description = 'Import medicine catalog from JSON file into medicines table';

    public function handle(): int
    {
        $fullPath = base_path($this->argument('path'));
        if (!is_file($fullPath)) {
            $this->error("File not found: {$fullPath}");
            return self::FAILURE;
        }

        $rows = json_decode(file_get_contents($fullPath), true);
        if (!is_array($rows)) {
            $this->error('Invalid JSON format.');
            return self::FAILURE;
        }

        $now = now();
        $hasCreatedAt = Schema::hasColumn('medicines', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('medicines', 'updated_at');
        $count = 0;

        foreach ($rows as $row) {
            if (empty($row['name'])) {
                continue;
            }
            $batch = $row['batch_no'] ?? 'AUTO-BATCH';
            $payload = [
                'name_bn' => $row['name_bn'] ?? $row['name'],
                'name_en' => $row['name_en'] ?? $row['name'],
                'generic_name' => $row['generic_name'] ?? '',
                'sale_price' => (float) ($row['sale_price'] ?? 0),
                'stock_qty' => (int) ($row['stock_qty'] ?? 0),
            ];
            if ($hasUpdatedAt) {
                $payload['updated_at'] = $now;
            }

            $existing = DB::table('medicines')
                ->where('name', $row['name'])
                ->where('batch_no', $batch)
                ->first();

            if ($existing) {
                DB::table('medicines')->where('id', $existing->id)->update($payload);
            } else {
                $insert = array_merge($payload, [
                    'name' => $row['name'],
                    'batch_no' => $batch,
                ]);
                if ($hasCreatedAt) {
                    $insert['created_at'] = $now;
                }
                DB::table('medicines')->insert($insert);
            }
            $count++;
        }

        $this->info("Imported/updated {$count} medicines.");
        return self::SUCCESS;
    }
}
