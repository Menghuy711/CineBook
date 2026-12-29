<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Seat | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('seats.index', ['hall_id' => $seat->hall_id]) }}"
                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                &larr; Back to {{ $seat->hall->name }} Seat Map
            </a>

            <div class="mt-4 flex items-center gap-4">
                <div class="flex h-14 min-w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-800 to-indigo-900 px-3 text-lg font-bold text-white shadow-md">
                    {{ $seat->seat_row }}{{ $seat->seat_number }}
                </div>

                <div>
                    <h1 class="text-3xl font-bold text-slate-900">
                        Edit Seat {{ $seat->seat_row }}{{ $seat->seat_number }}
                    </h1>

                    <p class="mt-1 text-sm text-slate-500">
                        Update the availability status for this seat in {{ $seat->hall->name }}.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('seats.update', $seat) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <!-- Seat Label -->
                    <div>
                        <label for="seat_label" class="mb-2 block text-sm font-semibold text-slate-700">
                            Seat Label
                        </label>

                        <input
                            type="text"
                            id="seat_label"
                            value="{{ $seat->seat_row }}{{ $seat->seat_number }}"
                            disabled
                            class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-medium text-slate-500">
                    </div>

                    <!-- Seat Type -->
                    <div>
                        <label for="seat_type_display" class="mb-2 block text-sm font-semibold text-slate-700">
                            Seat Type
                        </label>

                        <input
                            type="text"
                            id="seat_type_display"
                            value="{{ $seat->hall->seatType->name }} — ${{ number_format($seat->hall->seatType->base_price, 2) }}"
                            disabled
                            class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-medium text-slate-500">
                    </div>

                    <!-- Cinema -->
                    <div>
                        <label for="cinema_name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Cinema
                        </label>

                        <input
                            type="text"
                            id="cinema_name"
                            value="{{ $seat->hall->cinema->name }}"
                            disabled
                            class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-medium text-slate-500">
                    </div>

                    <!-- Hall -->
                    <div>
                        <label for="hall_name" class="mb-2 block text-sm font-semibold text-slate-700">
                            Hall
                        </label>

                        <input
                            type="text"
                            id="hall_name"
                            value="{{ $seat->hall->name }}"
                            disabled
                            class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-medium text-slate-500">
                    </div>

                    <!-- Status -->
                    <div class="sm:col-span-2">
                        <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">
                            Seat Status <span class="text-red-500" aria-hidden="true">*</span>
                        </label>

                        <select
                            name="status"
                            id="status"
                            required
                            @error('status') aria-invalid="true" aria-describedby="status-error" @enderror
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                            <option value="active" {{ old('status', $seat->status) === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive" {{ old('status', $seat->status) === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <p id="status-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-1.5 text-xs text-slate-500">
                            Only seat status can be changed. Seat type and base price are inherited from the hall.
                        </p>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('seats.index', ['hall_id' => $seat->hall_id]) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Update Seat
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
