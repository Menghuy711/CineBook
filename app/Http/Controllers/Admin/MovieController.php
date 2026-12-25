<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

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
}
