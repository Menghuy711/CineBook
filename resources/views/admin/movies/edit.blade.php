<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movie | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-4xl px-4 py-10">

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Edit Movie</h1>
            <p class="mt-2 text-slate-600">
                Update the movie information below.
            </p>
        </div>

        <!-- Edit Movie Form -->
        <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Movie Title -->
                <div class="mb-5">
                    <label for="title" class="mb-2 block font-medium text-slate-700">
                        Movie Title
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $movie->title) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required>

                    @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-5">
                    <label for="description" class="mb-2 block font-medium text-slate-700">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required>{{ old('description', $movie->description) }}</textarea>

                    @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Genre -->
                <div class="mb-5">
                    <label for="genre" class="mb-2 block font-medium text-slate-700">
                        Genre
                    </label>

                    <input
                        type="text"
                        id="genre"
                        name="genre"
                        value="{{ old('genre', $movie->genre) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required>

                    @error('genre')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Duration -->
                <div class="mb-5">
                    <label for="duration" class="mb-2 block font-medium text-slate-700">
                        Duration (minutes)
                    </label>

                    <input
                        type="number"
                        id="duration"
                        name="duration"
                        value="{{ old('duration', $movie->duration) }}"
                        min="1"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required>

                    @error('duration')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Release Date -->
                <div class="mb-5">
                    <label for="release_date" class="mb-2 block font-medium text-slate-700">
                        Release Date
                    </label>

                    <input
                        type="date"
                        id="release_date"
                        name="release_date"
                        value="{{ old('release_date', $movie->release_date->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required>

                    @error('release_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Poster -->
                <div class="mb-5">
                    <label class="mb-2 block font-medium text-slate-700">
                        Current Poster
                    </label>

                    @if ($movie->poster)
                    <img
                        src="{{ asset('storage/' . $movie->poster) }}"
                        alt="{{ $movie->title }}"
                        class="h-48 rounded-lg object-cover">
                    @else
                    <p class="text-sm text-slate-500">
                        No poster uploaded.
                    </p>
                    @endif
                </div>

                <!-- Replace Poster -->
                <div class="mb-6">
                    <label for="poster" class="mb-2 block font-medium text-slate-700">
                        Replace Poster (Optional)
                    </label>

                    <input
                        type="file"
                        id="poster"
                        name="poster"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3">

                    <p class="mt-1 text-sm text-slate-500">
                        Allowed formats: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB.
                    </p>

                    @error('poster')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex flex-col gap-3 sm:flex-row">

                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                        Update Movie
                    </button>

                    <a
                        href="{{ route('movies.index') }}"
                        class="rounded-lg bg-slate-200 px-6 py-3 text-center font-semibold text-slate-700 transition hover:bg-slate-300">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>