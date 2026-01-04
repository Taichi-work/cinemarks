<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            'アメリカ',
            '日本',
            'イギリス',
            'フランス',
            'ドイツ',
            'イタリア',
            'スペイン',
            'カナダ',
            'オーストラリア',
            'ニュージーランド',
            '韓国',
            '中国',
            '香港',
            '台湾',
            'インド',
            'タイ',
            'メキシコ',
            'ブラジル',
            'アルゼンチン',
            'ロシア',
            'スウェーデン',
            'ノルウェー',
            'デンマーク',
            'オランダ',
            'ベルギー',
            'スイス',
            'オーストリア',
            'ポーランド',
            'チェコ',
            'アイルランド',
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate(['name' => $country]);
        }

        $this->command->info('制作国データを投入しました: ' . count($countries) . '件');
    }
}