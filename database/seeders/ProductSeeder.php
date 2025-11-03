<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'product_code' => 'ak.1',
                'product_name' => 'baby length measuring board / papan pengukur panjang bayi',
                'varian_name' => 'elitech baby length measuring board / papan pengukur panjang bayi mtr baby-002',
                'description' => 'alat untuk mengukur panjang tubuh bayi secara akurat dengan papan pengukur khusus.',
            ],
            [
                'product_code' => 'ak.2',
                'product_name' => 'meteran pengukur tinggi badan',
                'varian_name' => 'elitech pengukur tinggi badan (pengukur lingkar badan) mtb-2mtr',
                'description' => 'meteran pengukur tinggi badan dengan desain portabel dan akurat.',
            ],
            [
                'product_code' => 'ak.3',
                'product_name' => 'penggaris pengukur tinggi badan',
                'varian_name' => 'elitech penggaris pengukur tinggi badan ptb-2mtr',
                'description' => 'penggaris vertikal untuk pengukuran tinggi badan dewasa dan anak-anak.',
            ],
            [
                'product_code' => 'ak.4',
                'product_name' => 'pengukur panjang badan bayi dan pengukur tinggi badan dewasa',
                'varian_name' => 'elitech pengukur panjang badan bayi dan pengukur tinggi badan dewasa ptb-2in1',
                'description' => 'perangkat multifungsi untuk pengukuran bayi dan dewasa dalam satu alat.',
            ],
            [
                'product_code' => 'ak.5',
                'product_name' => 'timbangan bayi digital',
                'varian_name' => 'elitech timbangan bayi digital digit-one baby (standard)',
                'description' => 'timbangan digital bayi dengan akurasi tinggi dan tampilan lcd.',
            ],
            [
                'product_code' => 'ak.6',
                'product_name' => 'timbangan bayi digital',
                'varian_name' => 'elitech timbangan bayi digital digit-one baby (dengan tas)',
                'description' => 'timbangan bayi digital dilengkapi tas untuk kemudahan mobilisasi.',
            ],
            [
                'product_code' => 'ak.7',
                'product_name' => 'timbangan bayi digital',
                'varian_name' => 'elitech timbangan bayi digital digit-one baby (dengan bluetooth)',
                'description' => 'timbangan bayi digital dengan konektivitas bluetooth untuk integrasi data.',
            ],
            [
                'product_code' => 'ak.8',
                'product_name' => 'timbangan bayi digital',
                'varian_name' => 'elitech timbangan bayi digital digit-one baby (dengan bluetooth dan tas)',
                'description' => 'model canggih dengan fitur bluetooth dan tas pelindung.',
            ],
            [
                'product_code' => 'ak.9',
                'product_name' => 'timbangan bayi digital',
                'varian_name' => 'elitech timbangan bayi digital digit-pro baby (standard)',
                'description' => 'timbangan bayi profesional dengan sensor presisi tinggi.',
            ],
            [
                'product_code' => 'ak.10',
                'product_name' => 'timbangan bayi digital',
                'varian_name' => 'elitech timbangan bayi digital digit-pro baby (dengan tas)',
                'description' => 'timbangan bayi versi pro dengan tas transport pelindung.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
