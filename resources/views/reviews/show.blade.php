<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            レビュー詳細
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- レビュー本体 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="mb-4">
                    <a href="{{ route('movies.show', $review->movie) }}" 
                       class="text-blue-500 hover:underline">
                        ← {{ $review->movie->title }} に戻る
                    </a>
                </div>

                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-2xl font-bold mb-2">
                            {{ $review->title ?? $review->user->name . 'のレビュー' }}
                        </h3>
                        <p class="text-gray-600">
                            {{ $review->user->name }} • 
                            {{ $review->created_at->format('Y年m月d日') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-yellow-500 text-2xl mb-1">★ {{ $review->rating }}</p>
                        @auth
                            @if(auth()->user()->isAdmin() || $review->user_id === auth()->id())
                                <div class="flex gap-2">
                                    <a href="{{ route('reviews.edit', $review) }}" 
                                       class="text-sm bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-1 rounded">
                                        編集
                                    </a>
                                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" 
                                          onsubmit="return confirm('本当に削除しますか?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-sm bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded">
                                            削除
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>

                <p class="text-gray-700 leading-relaxed mb-6 whitespace-pre-wrap">{{ $review->content }}</p>

                <!-- いいね・コメント数 -->
                <div class="flex gap-6 text-gray-600 mb-4">
                    @auth
                        @if($review->isLikedBy(auth()->user()))
                            <form method="POST" action="{{ route('reviews.unlike', $review) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="hover:text-red-500">
                                    ❤️ いいね {{ $review->likesCount() }}
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('reviews.like', $review) }}">
                                @csrf
                                <button type="submit" class="hover:text-red-500">
                                    🤍 いいね {{ $review->likesCount() }}
                                </button>
                            </form>
                        @endif
                    @else
                        <span>❤️ いいね {{ $review->likesCount() }}</span>
                    @endauth
                    <span>💬 コメント {{ $review->commentsCount() }}</span>
                </div>
            </div>

            <!-- コメント投稿フォーム -->
            @auth
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h4 class="font-bold mb-4">コメントを投稿</h4>
                    <form method="POST" action="{{ route('reviews.comments.store', $review) }}">
                        @csrf
                        <textarea name="content" rows="3" required
                                  placeholder="コメントを入力..."
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 mb-2"></textarea>
                        @error('content')
                            <p class="text-red-500 text-sm mb-2">{{ $message }}</p>
                        @enderror
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            投稿
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-gray-100 p-6 rounded-lg mb-6 text-center">
                    <p class="text-gray-600">
                        <a href="{{ route('login') }}" class="text-blue-500 hover:underline">ログイン</a>
                        してコメントを投稿
                    </p>
                </div>
            @endauth

            <!-- コメント一覧 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="font-bold mb-4">コメント ({{ $review->commentsCount() }})</h4>
                @forelse($review->comments as $comment)
                    <div class="border-b border-gray-200 pb-4 mb-4 last:border-b-0">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold">{{ $comment->user->name }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ $comment->created_at->format('Y年m月d日 H:i') }}
                                </p>
                            </div>
                            @auth
                                @if(auth()->user()->isAdmin() || $comment->user_id === auth()->id())
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" 
                                          onsubmit="return confirm('本当に削除しますか?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-500 hover:text-red-700 text-sm">
                                            削除
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                        <p class="text-gray-700 mt-2">{{ $comment->content }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">
                        まだコメントがありません
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>