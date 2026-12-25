<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        // Create Sample Category
        $general = Category::firstOrCreate(['name' => 'General']);
        
        // Create Sample Supplier
        $square = Supplier::firstOrCreate(['name' => 'Square Pharmaceuticals Ltd.']);
        $beximco = Supplier::firstOrCreate(['name' => 'Beximco Pharmaceuticals Ltd.']);
        $incepta = Supplier::firstOrCreate(['name' => 'Incepta Pharmaceuticals Ltd.']);

        $medicines = [
            [
                'name' => 'Napa',
                'generic_name' => 'Paracetamol',
                'dosage_form' => 'Tablet',
                'strength' => '500mg',
                'manufacturer' => 'Beximco',
                'indication_en' => 'Fever and mild to moderate pain.',
                'indication_bn' => 'জ্বর এবং হালকা থেকে মাঝারি ব্যথা।',
                'purchase_price' => 0.80,
                'sale_price' => 1.20,
            ],
            [
                'name' => 'Seclo',
                'generic_name' => 'Omeprazole',
                'dosage_form' => 'Capsule',
                'strength' => '20mg',
                'manufacturer' => 'Square',
                'indication_en' => 'Acidity, gastric ulcer, and GERD.',
                'indication_bn' => 'এসিডিটি, গ্যাস্ট্রিক আলসার এবং বুক জ্বালাপোড়া।',
                'purchase_price' => 3.50,
                'sale_price' => 5.00,
            ],
            [
                'name' => 'Ace Plus',
                'generic_name' => 'Paracetamol + Caffeine',
                'dosage_form' => 'Tablet',
                'strength' => '500mg+65mg',
                'manufacturer' => 'Square',
                'indication_en' => 'Severe pain and fever with fatigue.',
                'indication_bn' => 'তীব্র ব্যথা এবং ক্লান্তি সহ জ্বর।',
                'purchase_price' => 1.50,
                'sale_price' => 2.50,
            ],
            [
                'name' => 'Fenadin',
                'generic_name' => 'Fexofenadine Hydrochloride',
                'dosage_form' => 'Tablet',
                'strength' => '120mg',
                'manufacturer' => 'Renata',
                'indication_en' => 'Allergic rhinitis and skin allergies.',
                'indication_bn' => 'অ্যালার্জিজনিত সর্দি এবং ত্বকের অ্যালার্জি।',
                'purchase_price' => 6.00,
                'sale_price' => 8.00,
            ],
            [
                'name' => 'Monas',
                'generic_name' => 'Montelukast',
                'dosage_form' => 'Tablet',
                'strength' => '10mg',
                'manufacturer' => 'Acme',
                'indication_en' => 'Asthma and allergic rhinitis.',
                'indication_bn' => 'অ্যাজমা বা হাঁপানি এবং অ্যালার্জিজনিত সর্দি।',
                'purchase_price' => 12.00,
                'sale_price' => 15.00,
            ],
            [
                'name' => 'Maxpro',
                'generic_name' => 'Esomeprazole',
                'dosage_form' => 'Tablet',
                'strength' => '20mg',
                'manufacturer' => 'Renata',
                'indication_en' => 'Gastric ulcers and acid reflux.',
                'indication_bn' => 'গ্যাস্ট্রিক আলসার এবং বুক জ্বালাপোড়া।',
                'purchase_price' => 5.00,
                'sale_price' => 7.00,
            ],
        ];

        foreach ($medicines as $med) {
            Medicine::create(array_merge($med, [
                'category_id' => $general->id,
                'supplier_id' => $square->id, // Default to Square for now
                'stock_qty' => 100,
                'alert_qty' => 10,
                'status' => true,
            ]));
        }
    }
}
