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

                <div class="rounded-md border border-gray-200 p-4">
                    <h3 class="font-semibold">Movie Management</h3>
                    <p class="text-sm text-gray-600">Manage movies.</p>
                </div>

                <div class="rounded-md border border-gray-200 p-4">
                    <h3 class="font-semibold">Cinema Management</h3>
                    <p class="text-sm text-gray-600">Manage cinemas.</p>
                </div>

                <div class="rounded-md border border-gray-200 p-4">
                    <h3 class="font-semibold">Hall Management</h3>
                    <p class="text-sm text-gray-600">Manage cinema halls.</p>
                </div>

                <div class="rounded-md border border-gray-200 p-4">
                    <h3 class="font-semibold">Seat Management</h3>
                    <p class="text-sm text-gray-600">Manage seats and seat types.</p>
                </div>

                <div class="rounded-md border border-gray-200 p-4">
                    <h3 class="font-semibold">Showtime Management</h3>
                    <p class="text-sm text-gray-600">Manage movie showtimes.</p>
                </div>

                <div class="rounded-md border border-gray-200 p-4">
                    <h3 class="font-semibold">Booking Management</h3>
                    <p class="text-sm text-gray-600">View and manage bookings.</p>
                </div>

                <div class="rounded-md border border-blue-200 bg-blue-50 p-4 sm:col-span-2">
                    <h3 class="font-semibold">Admin Account Management</h3>
                    <p class="text-sm text-gray-600">
                        Create, view, edit, and deactivate Admin accounts.
                    </p>
                </div>

            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button
                    type="submit"
                    class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700"
                >
                    Logout
                </button>
            </form>

        </div>
    </div>
</body>

</html>
