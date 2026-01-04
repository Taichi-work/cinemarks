<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            映画情報の編集: {{ $movie->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('movies.update', $movie) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- タイトル -->
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                            タイトル <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title', $movie->title) }}" 
                               required
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- あらすじ -->
                    <div class="mb-4">
                        <label for="synopsis" class="block text-sm font-medium text-gray-700 mb-1">
                            あらすじ
                        </label>
                        <textarea id="synopsis" name="synopsis" rows="5" 
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('synopsis', $movie->synopsis) }}</textarea>
                        @error('synopsis')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- 公開日 -->
                        <div>
                            <label for="release_date" class="block text-sm font-medium text-gray-700 mb-1">
                                公開日
                            </label>
                            <input type="date" id="release_date" name="release_date" 
                                   value="{{ old('release_date', $movie->release_date?->format('Y-m-d')) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('release_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- 上映時間 -->
                        <div>
                            <label for="runtime" class="block text-sm font-medium text-gray-700 mb-1">
                                上映時間（分）
                            </label>
                            <input type="number" id="runtime" name="runtime" 
                                   value="{{ old('runtime', $movie->runtime) }}" 
                                   min="1"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('runtime')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- 監督 -->
                        <div>
                            <label for="director" class="block text-sm font-medium text-gray-700 mb-1">
                                監督
                            </label>
                            <input type="text" id="director" name="director" 
                                   value="{{ old('director', $movie->director) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('director')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- 脚本 -->
                        <div>
                            <label for="screenplay" class="block text-sm font-medium text-gray-700 mb-1">
                                脚本
                            </label>
                            <input type="text" id="screenplay" name="screenplay" 
                                   value="{{ old('screenplay', $movie->screenplay) }}" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @error('screenplay')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- 制作国 -->
                    <div class="mb-4">
                        <label for="country_id" class="block text-sm font-medium text-gray-700 mb-1">
                            制作国
                        </label>
                        <select id="country_id" name="country_id" 
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">選択してください</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" 
                                        {{ old('country_id', $movie->country_id) == $country->id ? 'selected' : '' }}>
                                    {{ $country->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('country_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ジャンル（複数選択） -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            ジャンル（複数選択可）
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                            @foreach($genres as $genre)
                                <label class="flex items-center">
                                    <input type="checkbox" name="genres[]" value="{{ $genre->id }}" 
                                           {{ in_array($genre->id, old('genres', $movie->genres->pluck('id')->toArray())) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <span class="ml-2 text-sm">{{ $genre->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('genres')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- タグ（複数選択） -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            タグ（複数選択可）
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                            @foreach($tags as $tag)
                                <label class="flex items-center">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                                           {{ in_array($tag->id, old('tags', $movie->tags->pluck('id')->toArray())) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <span class="ml-2 text-sm">{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('tags')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 出演者（複数選択） -->
                    <div class="mb-4">
                        <label for="castMembers" class="block text-sm font-medium text-gray-700 mb-1">
                            主な出演者（上から順に表示されます）
                        </label>
                        <select id="castMembers" name="castMembers[]" multiple size="10"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach($castMembers as $cast)
                                <option value="{{ $cast->id }}" 
                                        {{ in_array($cast->id, old('castMembers', $movie->castMembers->pluck('id')->toArray())) ? 'selected' : '' }}>
                                    {{ $cast->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-sm text-gray-500 mt-1">Ctrlキー（Macは⌘キー）を押しながらクリックで複数選択</p>
                        @error('castMembers')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 現在のポスター画像 -->
                    @if($movie->poster_image)
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                現在のポスター画像
                            </label>
                            <img src="{{ asset('storage/' . $movie->poster_image) }}" 
                                 alt="{{ $movie->title }}" 
                                 class="w-48 rounded">
                        </div>
                    @endif

                    <!-- ポスター画像 -->
                    <div class="mb-4">
                        <label for="poster_image" class="block text-sm font-medium text-gray-700 mb-1">
                            ポスター画像を変更
                        </label>
                        <input type="file" id="poster_image" name="poster_image" accept="image/*"
                               class="w-full">
                        <p class="text-sm text-gray-500 mt-1">※変更する場合のみファイルを選択してください</p>
                        @error('poster_image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 予告編URL -->
                    <div class="mb-4">
                        <label for="trailer_url" class="block text-sm font-medium text-gray-700 mb-1">
                            予告編URL（YouTube）
                        </label>
                        <input type="url" id="trailer_url" name="trailer_url" 
                               value="{{ old('trailer_url', $movie->trailer_url) }}" 
                               placeholder="https://www.youtube.com/watch?v=..."
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('trailer_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- サウンドトラックURL -->
                    <div class="mb-6">
                        <label for="soundtrack_url" class="block text-sm font-medium text-gray-700 mb-1">
                            サウンドトラックURL（Spotify）
                        </label>
                        <input type="url" id="soundtrack_url" name="soundtrack_url" 
                               value="{{ old('soundtrack_url', $movie->soundtrack_url) }}" 
                               placeholder="https://open.spotify.com/album/..."
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        @error('soundtrack_url')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            更新
                        </button>
                        <a href="{{ route('movies.show', $movie) }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded inline-block">
                            キャンセル
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>