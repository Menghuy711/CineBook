<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CinemaController extends Controller
{
    // ----- Display All Cinemas -----
    public function index(): View
    {
        $cinemas = Cinema::latest()->get();

        return view('admin.cinemas.index', compact('cinemas'));
    }

    // ----- Create Cinema -----
    public function create(): View
    {
        return view('admin.cinemas.create');
    }

    // ----- Store New Cinema -----
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i'],
            'google_map_link' => ['required', 'url:http,https', 'max:2048'],
        ]);

        Cinema::create($validated);

        return redirect()
            ->route('cinemas.index')
            ->with('success', 'Cinema created successfully!');
    }

    // ----- Edit Cinema -----
    public function edit(Cinema $cinema): View
    {
        return view('admin.cinemas.edit', compact('cinema'));
    }

    // ----- Update Cinema -----
    public function update(Request $request, Cinema $cinema): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i'],
            'google_map_link' => ['required', 'url:http,https', 'max:2048'],
        ]);

        $cinema->update($validated);

        return redirect()
            ->route('cinemas.index')
            ->with('success', 'Cinema updated successfully!');
    }

    // ----- Delete Cinema -----
    public function destroy(Cinema $cinema): RedirectResponse
    {
        // Prevent deletion if the cinema has existing halls
        if ($cinema->halls()->exists()) {
            return redirect()
                ->route('cinemas.index')
                ->with('error', 'This cinema cannot be deleted because it has existing halls.');
        }

        $cinema->delete();

        return redirect()
            ->route('cinemas.index')
            ->with('success', 'Cinema deleted successfully!');
    }
}
