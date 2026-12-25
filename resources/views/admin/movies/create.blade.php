<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Movie | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-4xl px-4 py-10">

        <!-- Page Header -->
        <div class="mb-8">
            <a href="{{ route('movies.index') }}"
                class="mb-4 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800">
                ← Back to Movies
            </a>

            <h1 class="text-3xl font-bold text-slate-900">
                Add New Movie
            </h1>

            <p class="mt-2 text-slate-500">
                Enter the movie information below to add it to CineBook.
            </p>
        </div>

        <!-- Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="mb-2 font-semibold">Please fix the following errors:</p>

                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <!-- Movie Title -->
                    <div class="sm:col-span-2">
                        <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">
                            Movie Title
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Enter movie title"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    </div>

                    <!-- Genre -->
                    <div>
                        <label for="genre" class="mb-2 block text-sm font-semibold text-slate-700">
                            Genre
                        </label>

                        <input
                            type="text"
                            id="genre"
                            name="genre"
                            placeholder="e.g. Action, Comedy, Horror"
                            value="{{ old('genre') }}"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    </div>

                    <!-- Duration -->
                    <div>
                        <label for="duration" class="mb-2 block text-sm font-semibold text-slate-700">
                            Duration (Minutes)
                        </label>

                        <input
                            type="number"
                            id="duration"
                            name="duration"
                            min="1"
                            placeholder="e.g. 120"
                            value="{{ old('duration') }}"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    </div>

                    <!-- Release Date -->
                    <div class="sm:col-span-2">
                        <label for="release_date" class="mb-2 block text-sm font-semibold text-slate-700">
                            Release Date
                        </label>

                        <input
                            type="date"
                            id="release_date"
                            name="release_date"
                            value="{{ old('release_date') }}"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                    </div>

                    <!-- Description -->
                    <div class="sm:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Write a short description of the movie..."

                            class="w-full resize-y rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description') }}</textarea>
                    </div>

                    <!-- Poster -->
                    <div class="sm:col-span-2">
                        <label for="poster" class="mb-2 block text-sm font-semibold text-slate-700">
                            Movie Poster (Optional)
                        </label>

                        <input
                            type="file"
                            id="poster"
                            name="poster"
                            accept="image/*"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">

                        <p class="mt-2 text-xs text-slate-500">
                            Upload a movie poster image.
                        </p>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('movies.index') }}"
                        class="rounded-lg border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        Save Movie
                    </button>

                </div>

            </form>

        </div>

    </div>

</body>

</html>