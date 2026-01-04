<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            レビューを編集: {{ $review->movie->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- 映画情報の簡易表示 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex gap-4">
                    @if($review->movie->poster_image)
                        <img src="{{ asset('storage/' . $review->movie->poster_image) }}" 
                             alt="{{ $review->movie->title }}" 
                             class="w-24 h-36 object-cover rounded">
                    @endif
                    <div>
                        <h3 class="text-lg font-bold">{{ $review->movie->title }}</h3>
                        @if($review->movie->release_date)
                            <p class="text-gray-600">{{ $review->movie->release_date->format('Y年') }}</p>
                        @endif
                        @if($review->movie->director)
                            <p class="text-gray-600">監督: {{ $review->movie->director }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('reviews.update', $review) }}">
                    @csrf
                    @method('PUT')

                    <!-- 評価（星） -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            評価 <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-2 items-center">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" 
                                           {{ old('rating', $review->rating) == $i ? 'checked' : '' }}
                                           required
                                           class="sr-only peer">
                                    <span class="text-3xl text-gray-300 peer-checked:text-yellow-500 hover:text-yellow-400">
                                        ★
                                    </span>
                                </label>
                            @endfor
                            <span class="ml-4 text-gray-600" id="rating-text">評価を選択してください</span>
                        </div>
                        @error('rating')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- タイトル -->
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                            タイトル（任意）
                        </label>
                        <input type="text" id="title" name="title" 
                               value="{{ old('title', $review->title) }}" 
                               placeholder="例: 感動的な物語でした"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- レビュー本文 -->
                    <div class="mb-6">
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
                            レビュー <span class="text-red-500">*</span>
                        </label>
                        <textarea id="content" name="content" rows="10" required
                                  placeholder="この映画についての感想を書いてください..."
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('content', $review->content) }}</textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            更新
                        </button>
                        <a href="{{ route('reviews.show', $review) }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded inline-block">
                            キャンセル
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // 評価選択時のテキスト更新
        document.querySelectorAll('input[name="rating"]').forEach(input => {
            input.addEventListener('change', function() {
                const rating = this.value;
                const text = ['', '1.0 - 最低', '2.0 - 悪い', '3.0 - 普通', '4.0 - 良い', '5.0 - 最高'];
                document.getElementById('rating-text').textContent = text[rating];
            });
        });

        // 初期値の表示
        const checkedRating = document.querySelector('input[name="rating"]:checked');
        if (checkedRating) {
            const text = ['', '1.0 - 最低', '2.0 - 悪い', '3.0 - 普通', '4.0 - 良い', '5.0 - 最高'];
            document.getElementById('rating-text').textContent = text[checkedRating.value];
        }
    </script>
</x-app-layout>