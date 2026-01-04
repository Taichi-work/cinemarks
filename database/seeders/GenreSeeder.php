<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'アクション',
            'アドベンチャー',
            'コメディ',
            'ドラマ',
            'ホラー',
            'スリラー',
            'サスペンス',
            'ミステリー',
            'SF',
            'ファンタジー',
            'ロマンス',
            'ミュージカル',
            'アニメーション',
            'ドキュメンタリー',
            '伝記',
            '歴史',
            '戦争',
            '西部劇',
            'クライム',
            'ファミリー',
            '青春',
            'スポーツ',
            '音楽',
            '恋愛',
            '時代劇',
        ];

        foreach ($genres as $genre) {
            Genre::firstOrCreate(['name' => $genre]);
        }

        $this->command->info('ジャンルデータを投入しました: ' . count($genres) . '件');
    }
}