<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Cinema | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('cinemas.index') }}"
                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                &larr; Back to Cinema Management
            </a>

            <h1 class="mt-4 text-3xl font-bold text-slate-900">
                Edit Cinema
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Update the information for {{ $cinema->name }}.
            </p>
        </div>

        <!-- Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('cinemas.update', $cinema) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <!-- Cinema Name -->
                    <div class="sm:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Cinema Name *
                        </label>

                        <input type="text" id="name" name="name"
                            value="{{ old('name', $cinema->name) }}"
                            required maxlength="255"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">
                            Address *
                        </label>

                        <input type="text" id="address" name="address"
                            value="{{ old('address', $cinema->address) }}"
                            required maxlength="255"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- City -->
                    <div>
                        <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">
                            City *
                        </label>

                        <input type="text" id="city" name="city"
                            value="{{ old('city', $cinema->city) }}"
                            required maxlength="255"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        @error('city')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Opening Time -->
                    <div>
                        <label for="opening_time" class="mb-2 block text-sm font-semibold text-slate-700">
                            Opening Time *
                        </label>

                        <input type="time" id="opening_time" name="opening_time"
                            value="{{ old('opening_time', $cinema->opening_time ? \Carbon\Carbon::parse($cinema->opening_time)->format('H:i') : '') }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        @error('opening_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Closing Time -->
                    <div>
                        <label for="closing_time" class="mb-2 block text-sm font-semibold text-slate-700">
                            Closing Time *
                        </label>

                        <input type="time" id="closing_time" name="closing_time"
                            value="{{ old('closing_time', $cinema->closing_time ? \Carbon\Carbon::parse($cinema->closing_time)->format('H:i') : '') }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        @error('closing_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                     <!-- Phone -->
                    <div>
                        <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">
                            Phone Number
                        </label>

                        <input type="text" id="phone" name="phone"
                            value="{{ old('phone', $cinema->phone) }}"
                            maxlength="255"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Google Maps Link -->
                    <div class="sm:col-span-2">
                        <label for="google_map_link" class="mb-2 block text-sm font-semibold text-slate-700">
                            Google Maps Link *
                        </label>

                        <input type="url" id="google_map_link" name="google_map_link"
                            value="{{ old('google_map_link', $cinema->google_map_link) }}"
                            required maxlength="2048"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        @error('google_map_link')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-slate-500">
                            Paste the Google Maps URL for this cinema location.
                        </p>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('cinemas.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        Update Cinema
                    </button>

                </div>

            </form>

        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            © {{ date('Y') }} CineBook. Administration Panel.
        </p>

    </div>

</body>

</html>
