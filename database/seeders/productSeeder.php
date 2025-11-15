<?php

namespace Database\Seeders;

use App\Models\products;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class productSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      products::create([
            'name' => 'منتج بنك الاسكندرية',
            'section_id' => 1,
            'description' => 'مفيش',
        ]);
        products::create([
            'name' => 'منتج بنك مصر',
            'section_id' => 2,
            'description' => 'مفيش',
        ]);
        products::create([
            'name' => 'منتج بنك القاهرة',
            'section_id' =>3,
            'description' => 'مفيش',
        ]);
        products::create([
            'name' => 'منتج بنك سمنود ',
            'section_id' => 4,
            'description' => 'مفيش',
        ]);
    }
}
