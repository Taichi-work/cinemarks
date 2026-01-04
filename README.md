# 🎬 Cinemarks - 映画評価アプリ

Filmarksを参考にした映画レビュー・評価アプリケーション（学習用プロジェクト）

![Laravel](https://img.shields.io/badge/Laravel-12-red?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.5-blue?logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-blue?logo=mysql)
![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-3.0-06B6D4?logo=tailwindcss)

---

## 📋 機能

### ✅ 実装済み機能（完成度95%）

#### 🎥 映画管理
- 映画の登録・編集・削除（管理者のみ）
- 映画一覧表示
- 映画詳細表示
- 検索・絞り込み（制作年、制作国、ジャンル、タグ）
- 注目の作品表示（レビュー評価上位10作品）

#### ⭐ レビュー機能
- レビュー投稿（星5段階評価 + 本文）
- レビュー編集・削除（投稿者本人・管理者のみ）
- レビュー詳細表示
- 評価分布の表示（横棒グラフ）
- 1ユーザー1映画1レビュー制限

#### 💬 コメント・いいね機能
- レビューへのコメント
- レビューへのいいね
- コメント・いいねの削除

#### 🔐 権限管理
- 管理者と一般ユーザーの権限分離
- 投稿者本人のみ編集・削除可能

### 🚀 今後の実装予定
- [ ] TMDb API統合（映画情報の自動取得）
- [ ] ユーザープロフィールページ
- [ ] ウォッチリスト機能
- [ ] 通知機能

---

## 🛠️ 技術スタック

| カテゴリ | 技術 |
|---------|------|
| **フレームワーク** | Laravel 12 |
| **言語** | PHP 8.5 |
| **データベース** | MySQL 8.0 |
| **フロントエンド** | Blade + Tailwind CSS |
| **認証** | Laravel Breeze |
| **開発環境** | Docker + Laravel Sail |

---

## 🚀 セットアップ

### 📦 必要要件
- Docker Desktop
- Git

### ⚙️ インストール手順

#### 1. リポジトリをクローン
```bash
git clone https://github.com/your-username/cinemarks.git
cd cinemarks
```

#### 2. 依存関係をインストール
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php85-composer:latest \
    composer install --ignore-platform-reqs
```

#### 3. .envファイルを作成
```bash
cp .env.example .env
```

#### 4. Sailを起動
```bash
./vendor/bin/sail up -d
```

#### 5. アプリケーションキーを生成
```bash
./vendor/bin/sail artisan key:generate
```

#### 6. データベースマイグレーション
```bash
./vendor/bin/sail artisan migrate
```

#### 7. ストレージリンクを作成
```bash
./vendor/bin/sail artisan storage:link
```

#### 8. 初期データを投入
```bash
./vendor/bin/sail artisan db:seed --class=CountrySeeder
./vendor/bin/sail artisan db:seed --class=GenreSeeder
./vendor/bin/sail artisan db:seed --class=TagSeeder
./vendor/bin/sail artisan db:seed --class=CastSeeder
```

#### 9. 管理者アカウントを作成
```bash
./vendor/bin/sail artisan tinker
```

Tinkerで以下を実行：
```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@admin.com';
$user->password = bcrypt('your-password');
$user->email_verified_at = now();
$user->save();
exit
```

#### 10. ブラウザでアクセス
```
http://localhost
```

---

## 👤 管理者アカウント

デフォルトの管理者判定は `app/Models/User.php` の `isAdmin()` メソッドで定義されています。

```php
public function isAdmin(): bool
{
    return $this->email === 'admin@admin.com';
}
```

管理者として認識されるには、上記のメールアドレスでユーザー登録する必要があります。

---

## 🗄️ データベース設計

### 主要テーブル

| テーブル名 | 説明 |
|-----------|------|
| `users` | ユーザー |
| `movies` | 映画 |
| `reviews` | レビュー |
| `comments` | コメント |
| `likes` | いいね |
| `countries` | 制作国 |
| `genres` | ジャンル |
| `tags` | タグ |
| `casts` | 出演者 |

### 中間テーブル

| テーブル名 | 説明 |
|-----------|------|
| `movie_genre` | 映画とジャンルの紐付け |
| `movie_tag` | 映画とタグの紐付け |
| `movie_cast` | 映画と出演者の紐付け |

---

## 📸 スクリーンショット

> ※ここに実際のスクリーンショットを追加予定

---

## 🎓 学習目的

このプロジェクトは以下の学習を目的として作成されました：

- Laravel のMVCアーキテクチャの理解
- CRUD操作の実装
- リレーショナルデータベース設計
- ユーザー認証と権限管理
- Tailwind CSSを使用したモダンなUI構築

---

## 📝 ライセンス

このプロジェクトは学習目的で作成されています。

---

## 👨‍💻 作者

**Taichi**

---

## 🙏 謝辞

このプロジェクトは [Filmarks](https://filmarks.com/) を参考にさせていただきました。
