<?php

namespace Database\Seeders;

use App\Models\Sections;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class sectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    //  $username = auth()->user()->name;
      Sections::create([
            'name' => 'بنك الاسكندرية',
            'description' => 'مفيش',
            'created_by'=>'hossam',
        ]);
        Sections::create([
            'name' => 'بنك مصر',
            'description' => 'مفيش',
            'created_by'=>'ali',
        ]);
        Sections::create([
            'name' => ' بنك القاهرة',
            'description' => 'مفيش',
            'created_by'=>'ahmed',
        ]);
        Sections::create([
            'name' => 'بنك سمنود',
            'description' => 'مفيش',
            'created_by'=>'mohamed'
        ]);
        Sections::create([
            'name' => 'بنك الاهلي',
            'description' => 'قسم خاص بالادوات ',
            'created_by'=>'gamal',
        ]);
    }
}
