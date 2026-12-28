
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Cinema | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-4xl px-4 py-10">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('cinemas.index') }}"
                class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                &larr; Back to Cinema Management
            </a>

            <h1 class="mt-4 text-3xl font-bold text-slate-900">
                Add New Cinema
            </h1>

            <p class="mt-2 text-slate-600">
                Enter the information below to register a new cinema branch.
            </p>
        </div>

        <!-- Form -->
        <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('cinemas.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <!-- Cinema Name -->
                    <div class="sm:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Cinema Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="name" name="name"
                            value="{{ old('name') }}" required maxlength="255"
                            placeholder="e.g. CineBook Aeon Mall"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="mb-2 block text-sm font-semibold text-slate-700">
                            Address <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="address" name="address"
                            value="{{ old('address') }}" required maxlength="255"
                            placeholder="Street or building address"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- City -->
                    <div>
                        <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">
                            City <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="city" name="city"
                            value="{{ old('city') }}" required maxlength="255"
                            placeholder="e.g. Phnom Penh"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('city')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="sm:col-span-2">
                        <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">
                            Phone Number <span class="font-normal text-slate-400">(Optional)</span>
                        </label>

                        <input type="text" id="phone" name="phone"
                            value="{{ old('phone') }}" maxlength="255"
                            placeholder="e.g. 012 345 678"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Opening Time -->
                    <div>
                        <label for="opening_time" class="mb-2 block text-sm font-semibold text-slate-700">
                            Opening Time <span class="text-red-500">*</span>
                        </label>

                        <input type="time" id="opening_time" name="opening_time"
                            value="{{ old('opening_time') }}" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('opening_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Closing Time -->
                    <div>
                        <label for="closing_time" class="mb-2 block text-sm font-semibold text-slate-700">
                            Closing Time <span class="text-red-500">*</span>
                        </label>

                        <input type="time" id="closing_time" name="closing_time"
                            value="{{ old('closing_time') }}" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('closing_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Google Maps Link -->
                    <div class="sm:col-span-2">
                        <label for="google_map_link" class="mb-2 block text-sm font-semibold text-slate-700">
                            Google Maps Link <span class="text-red-500">*</span>
                        </label>

                        <input type="url" id="google_map_link" name="google_map_link"
                            value="{{ old('google_map_link') }}" required maxlength="2048"
                            placeholder="https://maps.google.com/..."
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        <p class="mt-1 text-xs text-slate-500">
                            Paste the Google Maps URL for this cinema branch.
                        </p>

                        @error('google_map_link')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('cinemas.index') }}"
                        class="rounded-lg border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Save Cinema
                    </button>

                </div>

            </form>

        </div>

        <p class="mt-6 text-center text-sm text-slate-400">
            CineBook Cinema Management
        </p>

    </div>

</body>
</html>
