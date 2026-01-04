<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // タイトル
            $table->text('synopsis')->nullable(); // あらすじ
            $table->date('release_date')->nullable(); // 上映開始日
            $table->integer('runtime')->nullable(); // 上映時間（分）
            $table->string('director')->nullable(); // 監督
            $table->string('screenplay')->nullable(); // 脚本
            $table->string('poster_image')->nullable(); // ポスター画像のパス
            $table->string('trailer_url')->nullable(); // YouTube予告編URL
            $table->string('soundtrack_url')->nullable(); // Spotifyサウンドトラック URL
            $table->foreignId('country_id')->nullable()->constrained()->nullOnDelete(); // 制作国
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};