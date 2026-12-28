<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Management | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-indigo-950 to-violet-900 p-8 text-white shadow-xl">

            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                <div>
                    <a href="{{ auth()->user()->role === 'super_admin'
    ? route('super_admin.dashboard')
    : route('admin.dashboard') }}"
                        class="mb-5 inline-flex items-center gap-2 text-sm text-indigo-200 transition hover:text-white">
                        <span>&larr;</span> Back to Dashboard
                    </a>

                    <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">
                        CineBook Administration
                    </p>

                    <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Cinema Management
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                        Manage your cinema branches, locations, addresses, and contact information.
                    </p>
                </div>

                <a href="{{ route('cinemas.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 font-semibold text-indigo-950 shadow-lg transition hover:-translate-y-0.5 hover:bg-indigo-50">
                    <span class="text-xl">+</span>
                    Add New Cinema
                </a>

            </div>
        </div>

        <!-- Success Notification -->
        @if (session('success'))
        <div
            id="success-alert"
            role="status"
            aria-live="polite"
            class="mb-8 flex items-center justify-between gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-900 shadow-sm">

            <div>
                <p class="text-sm font-semibold text-emerald-900">
                    Success!
                </p>

                <p class="mt-0.5 text-sm text-emerald-700">
                    {{ session('success') }}
                </p>
            </div>

            <button
                type="button"
                aria-label="Dismiss success message"
                onclick="document.getElementById('success-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-emerald-700 transition hover:bg-emerald-100">
                &times;
            </button>

        </div>
        @endif

        <!-- Error Notification -->
        @if (session('error'))
        <div
            id="error-alert"
            role="alert"
            aria-live="assertive"
            class="mb-8 flex items-center justify-between gap-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-red-900 shadow-sm">

            <div>
                <p class="text-sm font-semibold text-red-900">
                    Unable to Complete!
                </p>

                <p class="mt-1 text-sm text-red-700">
                    {{ session('error') }}
                </p>
            </div>

            <button
                type="button"
                aria-label="Dismiss error message"
                onclick="document.getElementById('error-alert')?.remove()"
                class="shrink-0 rounded-lg p-2 text-red-700 transition hover:bg-red-100">
                &times;
            </button>

        </div>
        @endif

        <!-- Statistics -->
        <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Cinemas
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-slate-900">
                            {{ $cinemas->count() }}
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Cinema branches in your database
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-2xl">
                        🎥
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Collection Status
                        </p>

                        <h2 class="mt-2 text-xl font-bold text-emerald-600">
                            Active
                        </h2>

                        <p class="mt-2 text-xs text-slate-500">
                            Cinema management system
                        </p>
                    </div>

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-2xl">
                        ✓
                    </div>
                </div>
            </div>

        </div>

        <!-- Cinema Table Card -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <!-- Table Header -->
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-6 sm:flex-row sm:items-center">

                <div>
                    <h2 class="text-xl font-bold text-slate-900">
                        All Cinema Branches
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        View and manage your cinema locations.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700">
                    {{ $cinemas->count() }} Cinemas
                </span>

            </div>

            <!-- Table -->
            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-100">

                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Cinema Information
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Address
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                City
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Phone
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Opening Hours
                            </th>

                            <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                Google Maps
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">

                        @forelse ($cinemas as $cinema)

                        <tr class="transition duration-200 hover:bg-indigo-50/40">

                            <!-- Cinema Name -->
                            <td class="whitespace-nowrap px-6 py-5">
                                <div class="flex items-center gap-4">

                                    <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-slate-800 to-indigo-900 text-2xl text-white shadow-md">
                                        🎥
                                    </div>

                                    <div>
                                        <p class="font-bold text-slate-900">
                                            {{ $cinema->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Cinema ID: #{{ $cinema->id }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <!-- Address -->
                            <td class="px-6 py-5 text-sm text-slate-600">
                                {{ $cinema->address }}
                            </td>

                            <!-- City -->
                            <td class="whitespace-nowrap px-6 py-5">
                                <span class="rounded-full bg-violet-50 px-3 py-1.5 text-xs font-semibold text-violet-700">
                                    {{ $cinema->city }}
                                </span>
                            </td>

                            <!-- Phone -->
                            <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-600">
                                {{ $cinema->phone ?? 'Not provided' }}
                            </td>

                            <!-- Opening Hours -->
                            <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-600">
                                <div class="font-medium text-slate-800">
                                    {{ \Carbon\Carbon::parse($cinema->opening_time)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($cinema->closing_time)->format('h:i A') }}
                                </div>
                            </td>

                            <!-- Google Maps -->
                            <td class="whitespace-nowrap px-6 py-5">
                                <a href="{{ $cinema->google_map_link }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                    <span>📍</span>
                                    View Map
                                </a>
                            </td>


                            <!-- Actions -->
                            <td class="whitespace-nowrap px-6 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">

                                    <!-- Edit Button -->
                                    <a href="{{ route('cinemas.edit', $cinema) }}"
                                        class="inline-flex items-center rounded-lg bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-600 hover:text-white">
                                        Edit
                                    </a>

                                    <!-- Delete Form -->
                                    <form action="{{ route('cinemas.destroy', $cinema) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this cinema branch?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center rounded-lg bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-600 hover:text-white">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">

                                <div class="mx-auto max-w-sm">

                                    <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-100 to-violet-100 text-4xl">
                                        🎥
                                    </div>

                                    <h3 class="text-xl font-bold text-slate-900">
                                        No cinema branches yet
                                    </h3>

                                    <p class="mt-3 text-sm leading-6 text-slate-500">
                                        Your cinema list is currently empty.
                                        Start managing your locations by adding your first cinema branch.
                                    </p>

                                    <a href="{{ route('cinemas.create') }}"
                                        class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-indigo-700">
                                        <span class="text-lg">+</span>
                                        Add Your First Cinema
                                    </a>

                                </div>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Footer -->
            <div class="flex flex-col justify-between gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center">

                <p class="text-xs text-slate-500">
                    Showing {{ $cinemas->count() }} cinema branches
                </p>

                <p class="text-xs font-medium text-slate-400">
                    CineBook Cinema Management
                </p>

            </div>

        </div>

        <!-- Footer Note -->
        <div class="mt-6 text-center">
            <p class="text-xs text-slate-400">
                © {{ date('Y') }} CineBook. Administration Panel.
            </p>
        </div>

    </div>

</body>

</html>