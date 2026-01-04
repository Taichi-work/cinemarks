<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movie_cast', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cast_id')->constrained()->cascadeOnDelete();
            $table->integer('order')->default(0); // 出演順（主演から順に）
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movie_cast');
    }
};
