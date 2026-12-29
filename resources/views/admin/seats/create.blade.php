<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Seats | CineBook</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('seats.index', old('hall_id', $selectedHallId) ? ['hall_id' => old('hall_id', $selectedHallId)] : []) }}"
                class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                &larr; Back to Seat Management
            </a>

            <h1 class="mt-4 text-3xl font-bold text-slate-900">
                Generate Seats
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Select an empty hall, enter its rows and seats per row, and preview the cinema layout before generating.
            </p>
        </div>

        <!-- Form Card -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('seats.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <!-- Select Hall -->
                    <div class="sm:col-span-2">
                        <label for="hall_id" class="mb-2 block text-sm font-semibold text-slate-700">
                            Select Hall <span class="text-red-500" aria-hidden="true">*</span>
                        </label>

                        <select
                            name="hall_id"
                            id="hall_id"
                            required
                            @error('hall_id') aria-invalid="true" aria-describedby="hall_id-error" @enderror
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                            <option value="">Select a hall</option>

                            @foreach ($halls as $hall)
                                <option
                                    value="{{ $hall->id }}"
                                    data-seat-type="{{ $hall->seatType->name }} — ${{ number_format($hall->seatType->base_price, 2) }}"
                                    {{ old('hall_id', $selectedHallId) == $hall->id ? 'selected' : '' }}>
                                    {{ $hall->cinema->name }} - {{ $hall->name }} ({{ $hall->seatType->name }} — ${{ number_format($hall->seatType->base_price, 2) }})
                                </option>
                            @endforeach

                        </select>

                        @if ($halls->isEmpty())
                            <p id="no-empty-halls-help" class="mt-1.5 text-xs text-slate-500">
                                No empty halls are currently available. Every existing hall already has seats, or no halls have been added yet.
                            </p>
                        @endif

                        @error('hall_id')
                            <p id="hall_id-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Number of Rows -->
                    <div>
                        <label for="rows" class="mb-2 block text-sm font-semibold text-slate-700">
                            Number of Rows <span class="text-red-500" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="number"
                            name="rows"
                            id="rows"
                            value="{{ old('rows') }}"
                            min="1"
                            max="26"
                            inputmode="numeric"
                            required
                            placeholder="e.g. 5"
                            aria-describedby="rows-help{{ $errors->has('rows') ? ' rows-error' : '' }}"
                            @error('rows') aria-invalid="true" @enderror
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        <p id="rows-help" class="mt-1.5 text-xs text-slate-500">
                            Maximum 26 rows (A to Z).
                        </p>

                        @error('rows')
                            <p id="rows-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Seats Per Row -->
                    <div>
                        <label for="seats_per_row" class="mb-2 block text-sm font-semibold text-slate-700">
                            Seats Per Row <span class="text-red-500" aria-hidden="true">*</span>
                        </label>

                        <input
                            type="number"
                            name="seats_per_row"
                            id="seats_per_row"
                            value="{{ old('seats_per_row') }}"
                            min="1"
                            max="100"
                            inputmode="numeric"
                            required
                            placeholder="e.g. 10"
                            aria-describedby="seats_per_row-help{{ $errors->has('seats_per_row') ? ' seats_per_row-error' : '' }}"
                            @error('seats_per_row') aria-invalid="true" @enderror
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100">

                        <p id="seats_per_row-help" class="mt-1.5 text-xs text-slate-500">
                            Numbered sequentially starting at 1.
                        </p>

                        @error('seats_per_row')
                            <p id="seats_per_row-error" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Live Layout Preview -->
                    <div class="sm:col-span-2">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <p class="text-sm font-semibold text-slate-700">
                                Live Layout Preview
                            </p>

                            <p id="preview-summary" class="text-xs font-medium text-indigo-700">
                                Enter rows and seats per row to preview
                            </p>
                        </div>

                        <div class="overflow-hidden rounded-2xl bg-slate-950 p-5 text-white shadow-inner sm:p-6">
                            <div class="mx-auto mb-5 max-w-md text-center">
                                <svg class="mx-auto h-6 w-full" viewBox="0 0 400 28" preserveAspectRatio="none" aria-hidden="true">
                                    <path d="M 10 22 Q 200 2 390 22" fill="none" stroke="#818cf8" stroke-width="3.5" stroke-linecap="round" />
                                </svg>
                                <p class="text-[11px] font-bold uppercase tracking-[0.35em] text-indigo-200">
                                    Screen
                                </p>
                            </div>

                            <div id="preview-grid" class="overflow-x-auto pb-1">
                                <p class="py-6 text-center text-xs text-slate-400">
                                    Your generated seating map will appear here.
                                </p>
                            </div>

                            <p id="preview-note" hidden class="mt-3 text-center text-xs text-slate-400"></p>
                        </div>
                    </div>

                    <!-- Information -->
                    <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4 sm:col-span-2">
                        <h2 class="text-sm font-semibold text-indigo-950">
                            Seat Generation Information
                        </h2>

                        <p class="mt-1.5 text-sm text-indigo-800">
                            All generated seats will automatically inherit the selected hall's seat type and base price, and their initial status will be Active.
                        </p>

                        <p class="mt-1.5 text-sm text-indigo-800">
                            Example: 3 rows with 5 seats per row will generate A1–A5, B1–B5, and C1–C5.
                        </p>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">

                    <a href="{{ route('seats.index', old('hall_id', $selectedHallId) ? ['hall_id' => old('hall_id', $selectedHallId)] : []) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        @if ($halls->isEmpty()) disabled aria-describedby="no-empty-halls-help" @endif
                        class="inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-semibold shadow-sm transition {{ $halls->isEmpty()
                            ? 'cursor-not-allowed bg-slate-200 text-slate-500'
                            : 'bg-indigo-600 text-white hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600' }}">
                        Generate Seats
                    </button>

                </div>

            </form>

        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            © {{ date('Y') }} CineBook. Administration Panel.
        </p>

    </div>

    <script>
        (() => {
            const hallSelect = document.getElementById('hall_id');
            const rowsInput = document.getElementById('rows');
            const colsInput = document.getElementById('seats_per_row');
            const previewGrid = document.getElementById('preview-grid');
            const previewSummary = document.getElementById('preview-summary');
            const previewNote = document.getElementById('preview-note');

            const MAX_PREVIEW_COLS = 25;

            function makeSeatNode(num) {
                const wrap = document.createElement('div');
                wrap.className = 'relative inline-flex h-8 w-8 shrink-0 items-center justify-center';

                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.setAttribute('viewBox', '0 0 40 40');
                svg.setAttribute('class', 'h-8 w-8');
                svg.setAttribute('aria-hidden', 'true');

                const shapes = [
                    { x: 7, y: 4, width: 26, height: 23, rx: 6, fill: '#e2e8f0' },
                    { x: 3, y: 14, width: 6, height: 17, rx: 3, fill: '#cbd5e1' },
                    { x: 31, y: 14, width: 6, height: 17, rx: 3, fill: '#cbd5e1' },
                    { x: 7, y: 25, width: 26, height: 8, rx: 3, fill: '#cbd5e1' },
                ];

                shapes.forEach((attrs) => {
                    const rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
                    Object.entries(attrs).forEach(([k, v]) => rect.setAttribute(k, String(v)));
                    svg.appendChild(rect);
                });

                const span = document.createElement('span');
                span.className = 'pointer-events-none absolute top-[7px] text-[9px] font-bold leading-none text-slate-900';
                span.textContent = String(num);

                wrap.appendChild(svg);
                wrap.appendChild(span);
                return wrap;
            }

            function renderPreview() {
                const rows = parseInt(rowsInput.value, 10);
                const cols = parseInt(colsInput.value, 10);

                previewGrid.textContent = '';

                if (!rows || !cols || rows < 1 || cols < 1 || rows > 26) {
                    const placeholder = document.createElement('p');
                    placeholder.className = 'py-6 text-center text-xs text-slate-400';
                    placeholder.textContent = rows > 26
                        ? 'Enter 1 to 26 rows (A to Z) to preview.'
                        : 'Your generated seating map will appear here.';
                    previewGrid.appendChild(placeholder);
                    previewSummary.textContent = 'Enter rows and seats per row to preview';
                    previewNote.hidden = true;
                    return;
                }

                const total = rows * cols;
                const selectedOption = hallSelect.options[hallSelect.selectedIndex];
                const seatType = selectedOption?.dataset?.seatType || '';

                previewSummary.textContent = seatType
                    ? `${total} ${total === 1 ? 'seat' : 'seats'} will be generated (${seatType})`
                    : `${total} ${total === 1 ? 'seat' : 'seats'} will be generated`;

                const shownCols = Math.min(cols, MAX_PREVIEW_COLS);
                const stack = document.createElement('div');
                stack.className = 'mx-auto flex w-max min-w-full flex-col gap-2';

                for (let r = 0; r < rows; r++) {
                    const rowLabel = String.fromCharCode(65 + r);
                    const rowEl = document.createElement('div');
                    rowEl.className = 'flex items-center justify-center gap-2.5';

                    const leftLabel = document.createElement('span');
                    leftLabel.className = 'w-5 shrink-0 text-center text-[11px] font-bold text-slate-400';
                    leftLabel.textContent = rowLabel;

                    const seatsWrap = document.createElement('div');
                    seatsWrap.className = 'flex items-center justify-center gap-1';

                    for (let c = 1; c <= shownCols; c++) {
                        seatsWrap.appendChild(makeSeatNode(c));
                    }

                    const rightLabel = leftLabel.cloneNode(true);

                    rowEl.appendChild(leftLabel);
                    rowEl.appendChild(seatsWrap);
                    rowEl.appendChild(rightLabel);
                    stack.appendChild(rowEl);
                }

                previewGrid.appendChild(stack);

                if (cols > MAX_PREVIEW_COLS) {
                    previewNote.textContent = `Preview shows the first ${MAX_PREVIEW_COLS} seats per row; all ${total} seats will be generated when you submit.`;
                    previewNote.hidden = false;
                } else {
                    previewNote.hidden = true;
                }
            }

            hallSelect.addEventListener('change', renderPreview);
            rowsInput.addEventListener('input', renderPreview);
            colsInput.addEventListener('input', renderPreview);
            renderPreview();
        })();
    </script>

</body>

</html>
