<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            '感動',
            '泣ける',
            '笑える',
            'ハッピーエンド',
            'バッドエンド',
            'どんでん返し',
            '伏線回収',
            '考察',
            '名作',
            '隠れた名作',
            '初心者向け',
            '玄人向け',
            '家族で楽しめる',
            'デート向け',
            '一人で見たい',
            '何度も見たくなる',
            '映像美',
            'CGがすごい',
            '音楽が良い',
            '演技がすごい',
            '衝撃のラスト',
            '続編希望',
            '原作ファン必見',
            '実話ベース',
            '社会派',
            '哲学的',
            'メッセージ性',
            '爽快',
            'スカッとする',
            'ハラハラドキドキ',
            '怖い',
            'グロ注意',
            'R指定',
            '子供向け',
            'レトロ',
            'カルト',
            'B級',
            '邦画',
            '洋画',
            'アジア映画',
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(['name' => $tag]);
        }

        $this->command->info('タグデータを投入しました: ' . count($tags) . '件');
    }
}