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
                            aria-describedby="poster-help"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-md file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">

                        <p id="poster-help" class="mt-2 text-xs text-slate-500">
                            Upload a movie poster image.
                        </p>

                        <p id="poster-preview-error" role="alert" class="mt-2 hidden text-xs text-red-600"></p>
                        <p id="poster-preview-status" role="status" aria-live="polite" class="sr-only"></p>

                        <!-- Poster Preview -->
                        <div
                            id="poster-preview-wrapper"
                            class="mt-4 hidden rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                                <img
                                    id="poster-preview"
                                    alt="Selected movie poster preview"
                                    class="h-56 w-40 shrink-0 rounded-lg object-cover shadow-sm ring-1 ring-slate-200">

                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-slate-800">
                                        Poster Preview
                                    </p>
                                    <p
                                        id="poster-file-name"
                                        class="mt-1 truncate text-sm text-slate-600"></p>
                                    <p
                                        id="poster-file-size"
                                        class="mt-0.5 text-xs text-slate-500"></p>
                                    <button
                                        type="button"
                                        id="remove-poster-btn"
                                        class="mt-4 inline-flex items-center rounded-lg border border-red-200 bg-white px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                        Remove Image
                                    </button>
                                </div>
                            </div>
                        </div>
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

    <script>
        (() => {
            const posterInput = document.getElementById('poster');
            const previewWrapper = document.getElementById('poster-preview-wrapper');
            const previewImage = document.getElementById('poster-preview');
            const fileNameEl = document.getElementById('poster-file-name');
            const fileSizeEl = document.getElementById('poster-file-size');
            const removeBtn = document.getElementById('remove-poster-btn');
            const previewError = document.getElementById('poster-preview-error');
            const previewStatus = document.getElementById('poster-preview-status');

            let currentObjectUrl = null;

            function revokeCurrentUrl() {
                if (currentObjectUrl) {
                    URL.revokeObjectURL(currentObjectUrl);
                    currentObjectUrl = null;
                }
            }

            function formatFileSize(bytes) {
                if (bytes < 1024) {
                    return `${bytes} B`;
                }
                if (bytes < 1024 * 1024) {
                    return `${(bytes / 1024).toFixed(1)} KB`;
                }
                return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
            }

            function showError(message) {
                previewError.textContent = message;
                previewError.classList.remove('hidden');
                posterInput.setAttribute('aria-invalid', 'true');
            }

            function clearError() {
                previewError.textContent = '';
                previewError.classList.add('hidden');
                posterInput.removeAttribute('aria-invalid');
            }

            function clearPreview() {
                revokeCurrentUrl();
                previewImage.removeAttribute('src');
                previewImage.alt = 'Selected movie poster preview';
                fileNameEl.textContent = '';
                fileSizeEl.textContent = '';
                previewWrapper.classList.add('hidden');
            }

            function updatePosterPreview() {
                clearError();
                clearPreview();

                const file = posterInput.files && posterInput.files[0];
                if (!file) {
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    showError('Please select a valid image file to preview.');
                    return;
                }

                currentObjectUrl = URL.createObjectURL(file);
                previewImage.src = currentObjectUrl;
                previewImage.alt = `Preview of ${file.name}`;
                fileNameEl.textContent = file.name;
                fileSizeEl.textContent = formatFileSize(file.size);
                previewWrapper.classList.remove('hidden');
                previewStatus.textContent = `Poster preview ready: ${file.name}`;
            }

            posterInput.addEventListener('change', updatePosterPreview);

            previewImage.addEventListener('error', () => {
                if (!previewImage.hasAttribute('src')) {
                    return;
                }
                clearPreview();
                showError('Unable to preview this image file.');
            });

            removeBtn.addEventListener('click', () => {
                posterInput.value = '';
                clearError();
                clearPreview();
                previewStatus.textContent = 'Poster image removed.';
                posterInput.focus();
            });

            updatePosterPreview();
        })();
    </script>

</body>

</html>