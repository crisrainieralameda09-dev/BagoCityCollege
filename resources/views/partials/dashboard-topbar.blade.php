@php
    $dashboardTime = now('Asia/Manila');
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
    <div class="flex min-h-16 items-center justify-between gap-3 px-4 py-2 sm:px-6 lg:px-8">
        <img src="{{ asset('storage/bcc_logo.png') }}" alt="Bago City College" width="36" height="36" class="h-9 w-9 shrink-0 object-contain">

        <time id="dashboard-clock" datetime="{{ $dashboardTime->toIso8601String() }}" class="flex flex-col items-end gap-0.5 text-right sm:flex-row sm:items-center sm:gap-4">
            <span data-dashboard-date class="text-sm font-semibold leading-tight text-slate-700">{{ $dashboardTime->format('l, F j, Y') }}</span>
            <span class="text-sm font-bold tabular-nums text-[#002a52]">
                <span data-dashboard-time>{{ $dashboardTime->format('g:i:s A') }}</span>
                <abbr title="Philippine Time" class="ml-1 text-xs font-medium text-slate-600 no-underline">PHT</abbr>
            </span>
        </time>
    </div>
</header>

@once
    <script>
        (() => {
            const clock = document.getElementById('dashboard-clock');
            const date = clock.querySelector('[data-dashboard-date]');
            const time = clock.querySelector('[data-dashboard-time]');
            const dateFormat = new Intl.DateTimeFormat('en-US', {
                timeZone: 'Asia/Manila', weekday: 'long', month: 'long', day: 'numeric', year: 'numeric',
            });
            const timeFormat = new Intl.DateTimeFormat('en-US', {
                timeZone: 'Asia/Manila', hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true,
            });

            function updateClock() {
                const now = new Date();
                clock.dateTime = now.toISOString();
                date.textContent = dateFormat.format(now);
                time.textContent = timeFormat.format(now);
            }

            updateClock();
            window.setInterval(updateClock, 1000);
        })();
    </script>

    @include('partials.dashboard-confirmation')
@endonce
