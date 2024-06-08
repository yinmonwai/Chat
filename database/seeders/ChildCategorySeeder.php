<?php

namespace Database\Seeders;

use App\Models\ChildCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChildCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $columns = ['name'];
        $items = [
            ['အကြောင်းမိတ်ဆက်'],
            ['မျိုးကွဲများနှင့် အရည်အချင်း လက္ခဏာများ'],
            ['စိုက်နည်းစနစ်များ'],
            ['စိုက်ပျိုးရေးဆိုင်ရာ အလေ့အကျင့်ကောင်းများ'],
            ['ကာကွယ်ရေး'],
        ];

        foreach ($items as $item) {
            ChildCategory::create(array_combine($columns, $item));
        }
    }
}
