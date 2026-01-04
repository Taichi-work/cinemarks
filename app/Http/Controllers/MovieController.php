<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Country;
use App\Models\Genre;
use App\Models\Tag;
use App\Models\Cast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class MovieController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $query = Movie::query();

        if ($request->filled('year')) {
            $query->whereYear('release_date', $request->year);
        }

        if ($request->filled('country_id')) {
            $query->where('country_id', $request->country_id);
        }

        if ($request->filled('genre_id')) {
            $query->whereHas('genres', function ($q) use ($request) {
                $q->where('genres.id', $request->genre_id);
            });
        }

        if ($request->filled('tag_id')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag_id);
            });
        }

        $movies = $query->paginate(20);

        $featuredMovies = Movie::withAvg('reviews', 'rating')
            ->having('reviews_avg_rating', '>', 0)
            ->orderByDesc('reviews_avg_rating')
            ->limit(10)
            ->get();

        $countries = Country::all();
        $genres = Genre::all();
        $tags = Tag::all();

        return view('movies.index', compact(
            'movies',
            'featuredMovies',
            'countries',
            'genres',
            'tags'
        ));
    }

    public function show(Movie $movie)
    {
        $movie->load(['country', 'genres', 'tags', 'castMembers', 'reviews.user', 'reviews.likes', 'reviews.comments']);
        $ratingDistribution = $movie->ratingDistribution();
        return view('movies.show', compact('movie', 'ratingDistribution'));
    }

    public function create(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, '管理者のみがアクセスできます');
        }
    
        $countries = Country::all();
        $genres = Genre::all();
        $tags = Tag::all();
        $castMembers = Cast::all();
    
        return view('movies.create', compact('countries', 'genres', 'tags', 'castMembers')); // ← castMembers
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, '管理者のみがアクセスできます');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'release_date' => 'nullable|date',
            'runtime' => 'nullable|integer|min:1',
            'director' => 'nullable|string|max:255',
            'screenplay' => 'nullable|string|max:255',
            'poster_image' => 'nullable|image|max:2048',
            'trailer_url' => 'nullable|url',
            'soundtrack_url' => 'nullable|url',
            'country_id' => 'nullable|exists:countries,id',
            'genres' => 'nullable|array',
            'genres.*' => 'exists:genres,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'castMembers' => 'nullable|array',
            'casts.*' => 'exists:casts,id',
        ]);

        if ($request->hasFile('poster_image')) {
            $validated['poster_image'] = $request->file('poster_image')->store('posters', 'public');
        }

        $movie = Movie::create($validated);

        if ($request->filled('genres')) {
            $movie->genres()->attach($request->genres);
        }

        if ($request->filled('tags')) {
            $movie->tags()->attach($request->tags);
        }

        if ($request->filled('castMembers')) {
            foreach ($request->castMembers as $index => $castId) {
                $movie->castMembers()->attach($castId, ['order' => $index]);
            }
        }

        return redirect()->route('movies.show', $movie)
            ->with('success', '映画を登録しました');
    }

    public function edit(Request $request, Movie $movie)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, '管理者のみがアクセスできます');
        }

        $countries = Country::all();
        $genres = Genre::all();
        $tags = Tag::all();
        $castMembers = Cast::all();

        $movie->load(['genres', 'tags', 'castMembers']);

        return view('movies.edit', compact('movie', 'countries', 'genres', 'tags', 'castMembers'));
    }

    public function update(Request $request, Movie $movie)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, '管理者のみがアクセスできます');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'nullable|string',
            'release_date' => 'nullable|date',
            'runtime' => 'nullable|integer|min:1',
            'director' => 'nullable|string|max:255',
            'screenplay' => 'nullable|string|max:255',
            'poster_image' => 'nullable|image|max:2048',
            'trailer_url' => 'nullable|url',
            'soundtrack_url' => 'nullable|url',
            'country_id' => 'nullable|exists:countries,id',
            'genres' => 'nullable|array',
            'genres.*' => 'exists:genres,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'castMembers' => 'nullable|array',
            'casts.*' => 'exists:casts,id',
        ]);

        if ($request->hasFile('poster_image')) {
            if ($movie->poster_image) {
                Storage::disk('public')->delete($movie->poster_image);
            }
            $validated['poster_image'] = $request->file('poster_image')->store('posters', 'public');
        }

        $movie->update($validated);

        $movie->genres()->sync($request->genres ?? []);
        $movie->tags()->sync($request->tags ?? []);

        if ($request->filled('castMembers')) {
            $castsWithOrder = [];
            foreach ($request->castMembers as $index => $castId) {
                $castsWithOrder[$castId] = ['order' => $index];
            }
            $movie->castMembers()->sync($castsWithOrder);
        } else {
            $movie->castMembers()->sync([]);
        }

        return redirect()->route('movies.show', $movie)
            ->with('success', '映画情報を更新しました');
    }

    public function destroy(Request $request, Movie $movie)
    {
        $user = $request->user();
        if (!$user || !$user->isAdmin()) {
            abort(403, '管理者のみがアクセスできます');
        }

        if ($movie->poster_image) {
            Storage::disk('public')->delete($movie->poster_image);
        }

        $movie->delete();

        return redirect()->route('movies.index')
            ->with('success', '映画を削除しました');
    }
}