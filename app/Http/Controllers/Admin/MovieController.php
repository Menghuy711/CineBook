<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    // ----- Display All Movie -----
    public function index(): View
    {
        $movies = Movie::latest()->get();

        return view('admin.movies.index', compact('movies'));
    }
    // ----- Create Movie -----
    public function create(): View
    {
        return view('admin.movies.create');
    }

    // ----- Store New Movie -----
    public function store(Request $request): RedirectResponse
    {
        // Validate submitted movie information
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'genre' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:1'],
            'release_date' => ['required', 'date'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

        ]);
        // Upload poster if provided
        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('posters', 'public');
        }

        // Save movie to database
        Movie::create($validated);

        // Redirect back to movie list with success message
        return redirect()
            ->route('movies.index')
            ->with('success', 'Movie created successfully!');
    }

    // ----- Edit Movie -----
    public function edit(Movie $movie): View
    {
        return view('admin.movies.edit', compact('movie'));
    }


    // ----- Update Movie -----
    public function update(Request $request, Movie $movie): RedirectResponse
    {
        // Validate submitted movie information
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'genre' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'integer', 'min:1'],
            'release_date' => ['required', 'date'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Store the old poster path before updating
        $oldPoster = $movie->poster;

        // Upload new poster if provided
        if ($request->hasFile('poster')) {
            $newPoster = $request->file('poster')->store('posters', 'public');

            $validated['poster'] = $newPoster;
        }

        // Update movie information in database
        $movie->update($validated);

        // Delete old poster only if a new poster was uploaded
        if (isset($newPoster) && $oldPoster) {
            Storage::disk('public')->delete($oldPoster);
        }

        // Redirect to movie list with success message
        return redirect()
            ->route('movies.index')
            ->with('success', 'Movie updated successfully!');
    }


    // ----- Delete Movie -----
    public function destroy(Movie $movie): RedirectResponse
    {
        // Prevent deletion if the movie has existing showtimes
        if ($movie->showtimes()->exists()) {
            return redirect()
                ->route('movies.index')
                ->with('error', 'This movie cannot be deleted because it has existing showtimes.');
        }

        // Store poster path before deleting the movie
        $poster = $movie->poster;

        // Delete movie from database
        $movie->delete();

        // Delete poster file if it exists
        if ($poster) {
            Storage::disk('public')->delete($poster);
        }

        // Redirect with success message
        return redirect()
            ->route('movies.index')
            ->with('success', 'Movie deleted successfully!');
    }
}
