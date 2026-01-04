<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $movie->title }}
            </h2>
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="flex gap-2">
                        <a href="{{ route('movies.edit', $movie) }}" 
                           class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            編集
                        </a>
                        <form method="POST" action="{{ route('movies.destroy', $movie) }}" 
                              onsubmit="return confirm('本当に削除しますか?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                削除
                            </button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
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

            <!-- 映画情報の詳細 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- ポスター -->
                    <div>
                        @if($movie->poster_image)
                            <img src="{{ asset('storage/' . $movie->poster_image) }}" 
                                 alt="{{ $movie->title }}" 
                                 class="w-full rounded">
                        @else
                            <div class="w-full h-96 bg-gray-200 flex items-center justify-center rounded">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                    </div>

                    <!-- 映画情報 -->
                    <div class="md:col-span-2">
                        <h1 class="text-3xl font-bold mb-4">{{ $movie->title }}</h1>
                        
                        <div class="mb-4">
                            <span class="text-yellow-500 text-2xl">
                                ★ {{ $movie->averageRating() }}
                            </span>
                            <span class="text-gray-600 ml-2">
                                ({{ $movie->reviewCount() }}件のレビュー)
                            </span>
                        </div>

                        <div class="space-y-2 text-gray-700 mb-6">
                            @if($movie->release_date)
                                <p><strong>公開日:</strong> {{ $movie->release_date->format('Y年m月d日') }}</p>
                            @endif
                            @if($movie->country)
                                <p><strong>制作国:</strong> {{ $movie->country->name }}</p>
                            @endif
                            @if($movie->runtime)
                                <p><strong>上映時間:</strong> {{ $movie->runtime }}分</p>
                            @endif
                            @if($movie->director)
                                <p><strong>監督:</strong> {{ $movie->director }}</p>
                            @endif
                            @if($movie->screenplay)
                                <p><strong>脚本:</strong> {{ $movie->screenplay }}</p>
                            @endif
                        </div>

                        @if($movie->genres->isNotEmpty())
                            <div class="mb-4">
                                <strong class="block mb-2">ジャンル:</strong>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($movie->genres as $genre)
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                            {{ $genre->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($movie->tags->isNotEmpty())
                            <div class="mb-4">
                                <strong class="block mb-2">タグ:</strong>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($movie->tags as $tag)
                                        <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($movie->castMembers->isNotEmpty())
                            <div class="mb-4">
                                <strong class="block mb-2">主な出演者:</strong>
                                <p class="text-gray-700">
                                    {{ $movie->castMembers->pluck('name')->join('、') }}
                                </p>
                            </div>
                        @endif

                        @if($movie->synopsis)
                            <div class="mb-4">
                                <strong class="block mb-2">あらすじ:</strong>
                                <p class="text-gray-700 leading-relaxed">{{ $movie->synopsis }}</p>
                            </div>
                        @endif

                        @if($movie->trailer_url)
                            <div class="mb-4">
                                <strong class="block mb-2">予告編:</strong>
                                <a href="{{ $movie->trailer_url }}" target="_blank" 
                                   class="text-blue-500 hover:underline">
                                    YouTubeで見る
                                </a>
                            </div>
                        @endif

                        @if($movie->soundtrack_url)
                            <div class="mb-4">
                                <strong class="block mb-2">サウンドトラック:</strong>
                                <a href="{{ $movie->soundtrack_url }}" target="_blank" 
                                   class="text-green-500 hover:underline">
                                    Spotifyで聴く
                                </a>
                            </div>
                        @endif

                        @auth
                            <a href="{{ route('movies.reviews.create', $movie) }}" 
                               class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded mt-4">
                                レビューを書く
                            </a>
                        @else
                            <a href="{{ route('login') }}" 
                               class="inline-block bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded mt-4">
                                レビューを書くにはログイン
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- 評価分布 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold mb-4">評価の分布</h3>
                @php
                    $total = array_sum($ratingDistribution);
                @endphp
                @foreach(['4.1-5.0', '3.1-4.0', '2.1-3.0', '1.0-2.0'] as $range)
                    <div class="mb-3">
                        <div class="flex items-center gap-4">
                            <span class="w-20 text-sm text-gray-600">{{ $range }}</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-6 overflow-hidden">
                                @php
                                    $count = $ratingDistribution[$range];
                                    $percentage = $total > 0 ? ($count / $total) * 100 : 0;
                                @endphp
                                @if($percentage > 0)
                                    <div class="bg-yellow-500 h-full"></div>
                                @endif
                            </div>
                            <span class="w-12 text-sm text-gray-600">{{ $count }}件</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- レビュー一覧 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-bold mb-4">レビュー</h3>
                @forelse($movie->reviews as $review)
                    <div class="border-b border-gray-200 pb-6 mb-6 last:border-b-0">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="font-semibold">{{ $review->user->name }}の感想・評価</p>
                                @if($review->title)
                                    <p class="text-lg font-medium">{{ $review->title }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-yellow-500 text-lg">★ {{ $review->rating }}</p>
                                <p class="text-sm text-gray-500">
                                    {{ $review->created_at->format('Y年m月d日') }}
                                </p>
                            </div>
                        </div>
                        
                        <p class="text-gray-700 mb-3 leading-relaxed">{{ $review->content }}</p>
                        
                        <div class="flex gap-4 text-sm text-gray-600">
                            <a href="{{ route('reviews.show', $review) }}" 
                               class="hover:text-blue-500">
                                💬 コメント {{ $review->commentsCount() }}
                            </a>
                            <span>❤️ いいね {{ $review->likesCount() }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">
                        まだレビューがありません。最初のレビューを投稿しましょう！
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>