<?php

namespace Database\Seeders;

use App\Models\DashCard;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DashCardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DashCard::truncate();
        $columns = ['id', 'card_link', 'image_path', 'card_label'];
        $items = [
            [1, 'https://www.doa.gov.mm', '/style_images/card1.png', 'စိုက်ပျိုးရေးကဏ္ဍစုံလင် DOA Website'],
            [2, 'https://www.doa.gov.mm/fes', '/style_images/card2.png', 'စိုက်ပျိုးရေး နည်းပညာများ'],
            [3, 'https://www.doa.gov.mm/mis_market/index.php?route=market/weekly_crop_price_by_seller&filter_seller=4', '/style_images/card3.png', 'စိုက်ပျိုးရေးစျေးကွက် သတင်းအချက်အလက်များ'],
            [4, 'https://www.doa.gov.mm/elibrary_new', '/style_images/card4.png', 'စာအုပ်များဖတ်ရှုရန် e-library'],
        ];

        foreach ($items as $item) {
            DashCard::create(array_combine($columns, $item));
        }
    }
}
