<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cast;

class CastSeeder extends Seeder
{
    public function run(): void
    {
        $casts = [
            // 日本の俳優
            '役所広司',
            '菅田将暉',
            '広瀬すず',
            '橋本環奈',
            '山崎賢人',
            '吉沢亮',
            '浜辺美波',
            '佐藤健',
            '新垣結衣',
            '綾瀬はるか',
            '福山雅治',
            '木村拓哉',
            '阿部寛',
            '妻夫木聡',
            '長澤まさみ',
            
            // ハリウッドスター
            'トム・クルーズ',
            'レオナルド・ディカプリオ',
            'ブラッド・ピット',
            'ロバート・ダウニー・Jr',
            'クリス・エヴァンス',
            'スカーレット・ヨハンソン',
            'エマ・ワトソン',
            'ジェニファー・ローレンス',
            'アン・ハサウェイ',
            'ナタリー・ポートマン',
            'マット・デイモン',
            'ウィル・スミス',
            'デンゼル・ワシントン',
            'モーガン・フリーマン',
            'サミュエル・L・ジャクソン',
            'キアヌ・リーブス',
            'トム・ハンクス',
            'ジョニー・デップ',
            'クリスチャン・ベール',
            'ヒュー・ジャックマン',
        ];

        foreach ($casts as $cast) {
            Cast::firstOrCreate(['name' => $cast]);
        }

        $this->command->info('出演者データを投入しました: ' . count($casts) . '件');
    }
}