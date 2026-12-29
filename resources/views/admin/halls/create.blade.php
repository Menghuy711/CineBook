<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Hall | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-4xl px-4 py-10">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('halls.index') }}"
                class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                &larr; Back to Hall Management
            </a>

            <h1 class="mt-4 text-3xl font-bold text-slate-900">
                Add New Hall
            </h1>

            <p class="mt-2 text-slate-600">
                Enter the information below to register a new cinema hall.
            </p>
        </div>

        <!-- Form -->
        <div class="rounded-xl bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('halls.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <!-- Cinema -->
                    <div class="sm:col-span-2">
                        <label for="cinema_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Cinema Branch <span class="text-red-500">*</span>
                        </label>

                        <select id="cinema_id" name="cinema_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option value="">Select a cinema</option>

                            @foreach ($cinemas as $cinema)
                                <option value="{{ $cinema->id }}"
                                    {{ old('cinema_id') == $cinema->id ? 'selected' : '' }}>
                                    {{ $cinema->name }} - {{ $cinema->city }}
                                </option>
                            @endforeach

                        </select>

                        @error('cinema_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Seat Type -->
                    <div class="sm:col-span-2">
                        <label for="seat_type_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Seat Type <span class="text-red-500">*</span>
                        </label>

                        <select id="seat_type_id" name="seat_type_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option value="">Select a seat type</option>

                            @foreach ($seatTypes as $seatType)
                                <option value="{{ $seatType->id }}"
                                    {{ old('seat_type_id') == $seatType->id ? 'selected' : '' }}>
                                    {{ $seatType->name }} - ${{ number_format($seatType->base_price, 2) }}
                                </option>
                            @endforeach

                        </select>

                        @error('seat_type_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1 text-sm text-slate-500">
                            All seats generated in this hall will use this seat type and its base price.
                        </p>
                    </div>

                    <!-- Hall Name -->
                    <div class="sm:col-span-2">
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Hall Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="name" name="name"
                            value="{{ old('name') }}" required maxlength="255"
                            placeholder="e.g. Hall 1"
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Screening Format -->
                    <div class="sm:col-span-2">
                        <label for="screening_format" class="mb-2 block text-sm font-semibold text-slate-700">
                            Screening Format <span class="text-red-500">*</span>
                        </label>

                        <select id="screening_format" name="screening_format" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                            <option value="">Select screening format</option>

                            @foreach (['2D', '3D', '4DX', 'ScreenX', 'IMAX'] as $format)
                                <option value="{{ $format }}"
                                    {{ old('screening_format') == $format ? 'selected' : '' }}>
                                    {{ $format }}
                                </option>
                            @endforeach

                        </select>

                        @error('screening_format')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('halls.index') }}"
                        class="rounded-lg border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>

                    <button type="submit"
                        class="rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Save Hall
                    </button>

                </div>

            </form>

        </div>

        <p class="mt-6 text-center text-sm text-slate-400">
            CineBook Hall Management
        </p>

    </div>

</body>
</html>
