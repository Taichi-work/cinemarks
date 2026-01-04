<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                映画一覧
            </h2>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('movies.create') }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        新規映画登録
                    </a>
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

            <!-- 注目の作品 -->
            @if($featuredMovies->isNotEmpty())
                <div class="mb-8 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-2xl font-bold mb-4">Cinemarksで今注目の作品</h3>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        @foreach($featuredMovies as $movie)
                            <a href="{{ route('movies.show', $movie) }}" class="block hover:opacity-75">
                                @if($movie->poster_image)
                                    <img src="{{ asset('storage/' . $movie->poster_image) }}" 
                                         alt="{{ $movie->title }}" 
                                         class="w-full h-64 object-cover rounded">
                                @else
                                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded">
                                        <span class="text-gray-400">No Image</span>
                                    </div>
                                @endif
                                <div class="mt-2">
                                    <p class="font-semibold text-sm truncate">{{ $movie->title }}</p>
                                    <p class="text-yellow-500 text-sm">
                                        ★ {{ $movie->averageRating() }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 検索フィルター -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('movies.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">制作年</label>
                        <input type="number" name="year" value="{{ request('year') }}" 
                               placeholder="例: 2024" 
                               class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">制作国</label>
                        <select name="country_id" class="w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">すべて</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" 
                                        {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ジャンル</label>
                        <select name="genre_id" class="w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">すべて</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre->id }}" 
                                        {{ request('genre_id') == $genre->id ? 'selected' : '' }}>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">タグ</label>
                        <select name="tag_id" class="w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">すべて</option>
                            @foreach($tags as $tag)
                                <option value="{{ $tag->id }}" 
                                        {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="md:col-span-4 flex gap-2">
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            検索
                        </button>
                        <a href="{{ route('movies.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                            クリア
                        </a>
                    </div>
                </form>
            </div>

            <!-- 映画一覧 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @forelse($movies as $movie)
                        <a href="{{ route('movies.show', $movie) }}" class="block hover:opacity-75">
                            @if($movie->poster_image)
                                <img src="{{ asset('storage/' . $movie->poster_image) }}" 
                                     alt="{{ $movie->title }}" 
                                     class="w-full h-80 object-cover rounded">
                            @else
                                <div class="w-full h-80 bg-gray-200 flex items-center justify-center rounded">
                                    <span class="text-gray-400">No Image</span>
                                </div>
                            @endif
                            <div class="mt-3">
                                <p class="font-semibold truncate">{{ $movie->title }}</p>
                                <p class="text-sm text-gray-600">{{ $movie->release_date?->format('Y年') }}</p>
                                <p class="text-yellow-500 text-sm">
                                    ★ {{ $movie->averageRating() }} ({{ $movie->reviewCount() }}件)
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-full text-gray-500 text-center py-8">
                            映画が見つかりませんでした
                        </p>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $movies->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>