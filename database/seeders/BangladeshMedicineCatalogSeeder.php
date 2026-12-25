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
            return;
        }

        $items = [
            ['name' => "Napa 500mg", 'name_bn' => "নাপা ৫০০ মিগ্রা", 'name_en' => "Napa 500mg", 'generic_name' => "Paracetamol", 'batch_no' => "BATCH-NP-01", 'sale_price' => 1.20, 'stock_qty' => 500],
            ['name' => "Napa Extend 665mg", 'name_bn' => "নাপা এক্সটেন্ড ৬৬৫ মিগ্রা", 'name_en' => "Napa Extend 665mg", 'generic_name' => "Paracetamol", 'batch_no' => "BATCH-NE-01", 'sale_price' => 2.50, 'stock_qty' => 300],
            ['name' => "Ace 500mg", 'name_bn' => "এস ৫০০ মিগ্রা", 'name_en' => "Ace 500mg", 'generic_name' => "Paracetamol", 'batch_no' => "BATCH-AC-01", 'sale_price' => 1.00, 'stock_qty' => 400],
            ['name' => "Seclo 20mg", 'name_bn' => "সেকলো ২০ মিগ্রা", 'name_en' => "Seclo 20mg", 'generic_name' => "Omeprazole", 'batch_no' => "BATCH-SC-01", 'sale_price' => 7.00, 'stock_qty' => 400],
            ['name' => "Sergel 20mg", 'name_bn' => "সার্জেল ২০ মিগ্রা", 'name_en' => "Sergel 20mg", 'generic_name' => "Esomeprazole", 'batch_no' => "BATCH-SG-01", 'sale_price' => 7.00, 'stock_qty' => 400],
            ['name' => "Maxpro 20mg", 'name_bn' => "ম্যাক্সপ্রো ২০ মিগ্রা", 'name_en' => "Maxpro 20mg", 'generic_name' => "Esomeprazole", 'batch_no' => "BATCH-MP-01", 'sale_price' => 7.00, 'stock_qty' => 350],
            ['name' => "Losectil 20mg", 'name_bn' => "লুসেকটিল ২০ মিগ্রা", 'name_en' => "Losectil 20mg", 'generic_name' => "Omeprazole", 'batch_no' => "BATCH-LT-01", 'sale_price' => 6.00, 'stock_qty' => 250],
            ['name' => "Monas 10mg", 'name_bn' => "মোনাস ১০ মিগ্রা", 'name_en' => "Monas 10mg", 'generic_name' => "Montelukast", 'batch_no' => "BATCH-MN-01", 'sale_price' => 17.50, 'stock_qty' => 250],
            ['name' => "Montene 10mg", 'name_bn' => "মন্টিন ১০ মিগ্রা", 'name_en' => "Montene 10mg", 'generic_name' => "Montelukast", 'batch_no' => "BATCH-MT-01", 'sale_price' => 16.00, 'stock_qty' => 200],
            ['name' => "Fexo 120mg", 'name_bn' => "ফেক্সো ১২০ মিগ্রা", 'name_en' => "Fexo 120mg", 'generic_name' => "Fexofenadine Hydrochloride", 'batch_no' => "BATCH-FX-01", 'sale_price' => 9.00, 'stock_qty' => 300],
            ['name' => "Alatrol 10mg", 'name_bn' => "অ্যালাট্রল ১০ মিগ্রা", 'name_en' => "Alatrol 10mg", 'generic_name' => "Cetirizine Dihydrochloride", 'batch_no' => "BATCH-AL-01", 'sale_price' => 3.00, 'stock_qty' => 300],
            ['name' => "Azithro 500mg", 'name_bn' => "অ্যাজিথ্রো ৫০০ মিগ্রা", 'name_en' => "Azithro 500mg", 'generic_name' => "Azithromycin", 'batch_no' => "BATCH-AZ-01", 'sale_price' => 35.00, 'stock_qty' => 150],
            ['name' => "Cef-3 200mg", 'name_bn' => "সেফ-৩ ২০০ মিগ্রা", 'name_en' => "Cef-3 200mg", 'generic_name' => "Cefixime", 'batch_no' => "BATCH-CF-01", 'sale_price' => 35.00, 'stock_qty' => 150],
            ['name' => "Ciprocin 500mg", 'name_bn' => "সিপ্রোসিন ৫০০ মিগ্রা", 'name_en' => "Ciprocin 500mg", 'generic_name' => "Ciprofloxacin", 'batch_no' => "BATCH-CP-01", 'sale_price' => 15.00, 'stock_qty' => 180],
            ['name' => "Flagyl 400mg", 'name_bn' => "ফ্ল্যাজিল ৪০০ মিগ্রা", 'name_en' => "Flagyl 400mg", 'generic_name' => "Metronidazole", 'batch_no' => "BATCH-FL-01", 'sale_price' => 1.80, 'stock_qty' => 400],
            ['name' => "Filmet 400mg", 'name_bn' => "ফিলমেট ৪০০ মিগ্রা", 'name_en' => "Filmet 400mg", 'generic_name' => "Metronidazole", 'batch_no' => "BATCH-FM-01", 'sale_price' => 1.50, 'stock_qty' => 300],
            ['name' => "V Rugged / Taven 5mg", 'name_bn' => "টাভেন ৫ মিগ্রা", 'name_en' => "Taven 5mg", 'generic_name' => "Amlodipine", 'batch_no' => "BATCH-TV-01", 'sale_price' => 6.00, 'stock_qty' => 200],
            ['name' => "Losar 50mg", 'name_bn' => "লোসার ৫০ মিগ্রা", 'name_en' => "Losar 50mg", 'generic_name' => "Losartan Potassium", 'batch_no' => "BATCH-LS-01", 'sale_price' => 8.00, 'stock_qty' => 200],
            ['name' => "Bizoran 5/20", 'name_bn' => "বিজোরান ৫/২০", 'name_en' => "Bizoran 5/20", 'generic_name' => "Olmesartan + Amlodipine", 'batch_no' => "BATCH-BZ-01", 'sale_price' => 22.00, 'stock_qty' => 150],
            ['name' => "Comet 500mg", 'name_bn' => "কমেট ৫০০ মিগ্রা", 'name_en' => "Comet 500mg", 'generic_name' => "Metformin Hydrochloride", 'batch_no' => "BATCH-CM-01", 'sale_price' => 4.00, 'stock_qty' => 250],
            ['name' => "Ecosprin 75mg", 'name_bn' => "ইকোস্প্রিন ৭৫ মিগ্রা", 'name_en' => "Ecosprin 75mg", 'generic_name' => "Aspirin", 'batch_no' => "BATCH-ES-01", 'sale_price' => 1.00, 'stock_qty' => 300],
            ['name' => "Clopid 75mg", 'name_bn' => "ক্লোপিড ৭৫ মিগ্রা", 'name_en' => "Clopid 75mg", 'generic_name' => "Clopidogrel", 'batch_no' => "BATCH-CL-01", 'sale_price' => 14.00, 'stock_qty' => 150],
            ['name' => "Atorva 10mg", 'name_bn' => "অ্যাটরভা ১০ মিগ্রা", 'name_en' => "Atorva 10mg", 'generic_name' => "Atorvastatin", 'batch_no' => "BATCH-AT-01", 'sale_price' => 10.00, 'stock_qty' => 200],
            ['name' => "Rorel 10mg", 'name_bn' => "রোরেল ১০ মিগ্রা", 'name_en' => "Rorel 10mg", 'generic_name' => "Rosuvastatin", 'batch_no' => "BATCH-RR-01", 'sale_price' => 14.00, 'stock_qty' => 180],
            ['name' => "Orsaline-N", 'name_bn' => "ওরস্যালাইন-এন", 'name_en' => "Orsaline-N", 'generic_name' => "Oral Rehydration Salts", 'batch_no' => "BATCH-OR-01", 'sale_price' => 6.00, 'stock_qty' => 600],
            ['name' => "Histacin Syrup", 'name_bn' => "হিস্টাসিন সিরাপ", 'name_en' => "Histacin Syrup", 'generic_name' => "Chlorpheniramine Maleate", 'batch_no' => "BATCH-HS-01", 'sale_price' => 35.00, 'stock_qty' => 120],
            ['name' => "Calbo-D", 'name_bn' => "ক্যালবো-ডি", 'name_en' => "Calbo-D", 'generic_name' => "Calcium Carbonate + Vitamin D3", 'batch_no' => "BATCH-CD-01", 'sale_price' => 8.00, 'stock_qty' => 250],
            ['name' => "Becosice-G", 'name_bn' => "বেকোসিস-জি", 'name_en' => "Becosice-G", 'generic_name' => "Vitamin B Complex + Zinc", 'batch_no' => "BATCH-BC-01", 'sale_price' => 2.50, 'stock_qty' => 300],
            ['name' => "Neuro-B", 'name_bn' => "নিউরো-বি", 'name_en' => "Neuro-B", 'generic_name' => "Vitamin B1, B6, B12", 'batch_no' => "BATCH-NB-01", 'sale_price' => 9.00, 'stock_qty' => 200],
            ['name' => "Pantonix 20mg", 'name_bn' => "প্যান্টোনিক্স ২০ মিগ্রা", 'name_en' => "Pantonix 20mg", 'generic_name' => "Pantoprazole", 'batch_no' => "BATCH-PT-01", 'sale_price' => 7.00, 'stock_qty' => 250],
        ];

        $now = now();
        $hasCreatedAt = Schema::hasColumn('medicines', 'created_at');
        $hasUpdatedAt = Schema::hasColumn('medicines', 'updated_at');

        foreach ($items as $item) {
            $payload = [
                'name_bn' => $item['name_bn'],
                'name_en' => $item['name_en'],
                'generic_name' => $item['generic_name'],
                'sale_price' => $item['sale_price'],
                'stock_qty' => $item['stock_qty'],
            ];

            if ($hasUpdatedAt) {
                $payload['updated_at'] = $now;
            }

            $existing = DB::table('medicines')
                ->where('name', $item['name'])
                ->where('batch_no', $item['batch_no'])
                ->first();

            if ($existing) {
                DB::table('medicines')->where('id', $existing->id)->update($payload);
            } else {
                $insert = array_merge($payload, [
                    'name' => $item['name'],
                    'batch_no' => $item['batch_no'],
                ]);
                if ($hasCreatedAt) {
                    $insert['created_at'] = $now;
                }
                DB::table('medicines')->insert($insert);
            }
        }
    }
}
