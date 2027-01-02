<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineBook Super Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 text-gray-900">
    <div class="mx-auto max-w-4xl px-4 py-12">
        <div class="rounded-lg bg-white p-8 shadow-sm">

            <h1 class="mb-3 text-2xl font-bold">
                CineBook Super Admin Dashboard
            </h1>

            <p class="mb-2 text-lg">
                Welcome, <strong>{{ auth()->user()?->name ?? 'Guest' }}</strong>!
            </p>

            <p class="mb-6 text-green-700">
                You are logged in as a Super Admin.
            </p>

            <h2 class="mb-4 text-xl font-semibold">
                Management
            </h2>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <!-- Movie Management -->
                <a href="{{ route('movies.index') }}"
                    class="group block rounded-xl border border-gray-200 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">

                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl transition group-hover:bg-indigo-600">
                            🎬
                        </div>

                        <span class="text-sm font-semibold text-indigo-600 transition group-hover:translate-x-1">
                            Manage Movies →
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Movie Management
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Add, edit, and manage your movie collection.
                    </p>

                </a>

                <!-- Cinema Management -->
                <a href="{{ route('cinemas.index') }}"
                    class="group block rounded-xl border border-gray-200 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">

                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl transition group-hover:bg-indigo-600">
                            🎥
                        </div>

                        <span class="text-sm font-semibold text-indigo-600 transition group-hover:translate-x-1">
                            Manage Cinemas →
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Cinema Management
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Add, edit, and manage your cinema branches.
                    </p>

                </a>

                <!-- Hall Management -->
                <a href="{{ route('halls.index') }}"
                    class="group block rounded-xl border border-gray-200 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">

                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl transition group-hover:bg-indigo-600">
                            🏛️
                        </div>

                        <span class="text-sm font-semibold text-indigo-600 transition group-hover:translate-x-1">
                            Manage Halls →
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Hall Management
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Manage cinema halls and screening formats.
                    </p>

                </a>

                <!-- Seat Management -->
                <a href="{{ route('seats.index') }}"
                    class="group block rounded-xl border border-gray-200 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">

                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl transition group-hover:bg-indigo-600">
                            💺
                        </div>

                        <span class="text-sm font-semibold text-indigo-600 transition group-hover:translate-x-1">
                            Manage Seats →
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Seat Management
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Generate, edit, and manage cinema hall seats.
                    </p>

                </a>

                <!-- Showtime Management -->
                <a href="{{ route('showtimes.index') }}"
                    class="group block rounded-xl border border-gray-200 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">

                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl transition group-hover:bg-indigo-600">
                            🕒
                        </div>

                        <span class="text-sm font-semibold text-indigo-600 transition group-hover:translate-x-1">
                            Manage Showtimes →
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Showtime Management
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Schedule movies, manage screening times, and prevent hall scheduling conflicts.
                    </p>

                </a>

                <!-- Booking Management -->
                <a href="{{ route('admin.bookings.index') }}"
                    class="group block rounded-xl border border-gray-200 bg-white p-5 transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-lg">

                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-2xl transition group-hover:bg-indigo-600">
                            🎟️
                        </div>

                        <span class="text-sm font-semibold text-indigo-600 transition group-hover:translate-x-1">
                            Manage Bookings →
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Booking Management
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        View booking details, check payment statuses, and manage customer bookings.
                    </p>

                </a>

                <!-- Admin Account Management (Upcoming) -->
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 sm:col-span-2">

                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-2xl">
                        👤
                    </div>

                    <h3 class="text-lg font-bold text-gray-900">
                        Admin Account Management
                    </h3>

                    <p class="mt-2 text-sm text-gray-500">
                        Create, view, edit, and deactivate Admin accounts.
                    </p>

                </div>

            </div>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf

                <button
                    type="submit"
                    class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700">
                    Logout
                </button>
            </form>

        </div>
    </div>
</body>

</html>